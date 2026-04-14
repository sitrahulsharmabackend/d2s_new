<?php

namespace App\Services;

use DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class FeeCollectionService
{
    protected $model;
    protected $instModel;

    public function __construct($model, $instModel)
    {
        $this->model = $model;
        $this->instModel = $instModel;
    }

    public function collect($request)
    {
        DB::beginTransaction();

        try {
            $data = $this->prepareRequest($request);

            $student = $this->getStudent($data['student_id']);

            $feeData = $this->prepareFeeData($student);

            foreach ($data['fees_type'] as $feeType) {
                $this->processFeeType($feeType, $data, $feeData);
            }

            DB::commit();

            return ['status' => true, 'message' => 'Fees saved successfully.', 'redirect' => $is_insert_record ? route('fees-collection.generateReceipt', ['id' => $transId]) : ''];

        } catch (\Exception $e) {
            DB::rollBack();
            return [
                'status' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    private function prepareRequest($request)
    {
        return [
            'student_id' => $request->student_id,
            'class_section' => explode('_', $request->class_id),
            'fees_amount' => $request->fees_amount ?? [],
            'installments' => $request->installments ?? [],
            'deposit_via' => $request->deposit_via,
            'is_installment' => $request->deposit_via == 1,
            'date' => $request->date ? Carbon::parse($request->date) : now(),
            'description' => $request->description ?? '',
            'fees_type' => app(\App\Repositories\School\FeesRepository::class)
                ->getFeesTypeByClass(...explode('_', $request->class_id))
        ];
    }

    private function getStudent($student_id)
    {
        $student = \App\Models\StudentEnvelope::with([
            'installments',
            'feeAssignments',
            'feeCollections'
        ])->find($student_id);

        if (!$student) {
            throw new \Exception("Student not found");
        }

        return $student;
    }

    private function prepareFeeData($student)
    {
        return [
            'assignments' => $student->feeAssignments,
            'collections' => $student->feeCollections,
            'installments' => $student->installments
        ];
    }

    private function processFeeType($feeType, $data, $feeData)
    {
        $fees_id = $feeType->feestype->id;
        $amount = floatval($data['fees_amount'][$fees_id] ?? 0);

        if ($amount <= 0 && $data['is_installment']) {
            return;
        }

        $summary = $this->calculateSummary($fees_id, $feeData);

        $this->validateAmount($amount, $summary);

        if ($feeType->type_of_fees_type == 1) {
            $this->handleInstallments($fees_id, $amount, $data, $feeData, $summary);
        } else {
            $this->handleDirectFee($fees_id, $amount, $summary);
        }
    }

    private function calculateSummary($fees_id, $feeData)
    {
        $assign = $feeData['assignments']->where('fees_id', $fees_id);
        $collect = $feeData['collections']->where('fees_id', $fees_id);

        return [
            'assigned' => $assign->sum('amount'),
            'discount' => $assign->sum('discount'),
            'paid' => $collect->sum('amount'),
            'used_discount' => $collect->sum('discount')
        ];
    }

    private function validateAmount($amount, $summary)
    {
        $remaining = $summary['assigned'] - ($summary['paid'] + $summary['used_discount']);

        if ($amount > $remaining) {
            throw new \Exception("Amount exceeds remaining fees");
        }
    }

    private function handleInstallments($fees_id, $amount, $data, $feeData, $summary)
    {
        $remaining = $amount;

        foreach ($data['installments'] as $instId) {

            $due = $this->getInstallmentDue($fees_id, $instId, $feeData);

            if ($due <= 0) continue;

            $pay = min($due, $remaining);

            $this->saveInstallment($fees_id, $instId, $pay);

            $remaining -= $pay;

            if ($remaining <= 0) break;
        }
    }

    private function getInstallmentDue($fees_id, $instId, $feeData)
    {
        // Simplified (you can expand later)
        return 1000;
    }

    private function saveInstallment($fees_id, $instId, $amount)
    {
        $inst = new $this->instModel;

        $inst->fees_id = $fees_id;
        $inst->installment_id = $instId;
        $inst->amount = $amount;

        $inst->save();
    }

    private function handleDirectFee($fees_id, $amount, $summary)
    {
        $db = new $this->model;

        $db->fees_id = $fees_id;
        $db->amount = $amount;
        $db->discount = max(0, $summary['discount'] - $summary['used_discount']);
        $db->created_by = Auth::id();

        $db->save();
    }
}