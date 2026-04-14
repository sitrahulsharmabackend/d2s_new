<?php

namespace App\Http\Resources\school;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Request;
use DB;

class FeesCollectView extends JsonResource
{
    public function toArray(Request $request): array
    {

        $feesRepository = app(\App\Repositories\School\FeesRepository::class);
        $fees_type = $feesRepository->getFeesTypeByClass($this->class_id, $this->section_id);

        $late_fees_record = $this->additional['late_fees_record'] ?? collect();
        $Installment = $this->additional['Installment'] ?? [];

        $feeAssignmentsInstallments = $this->whenLoaded('installments') ? $this->installments : [];

        $feeAssignments = $this->whenLoaded('feeAssignments')
            ? $this->feeAssignments->map(function ($assignment) use ($feeAssignmentsInstallments) {
                return [
                    'fees_id' => $assignment->fees_id,
                    'amount' => $assignment->amount,
                    'discount' => $assignment->discount,
                    'assignment_installment_id' => $assignment->installment_id,
                    'type' => 'assignment',
                    'assignmentFeesInstallmentStudent' => collect($feeAssignmentsInstallments)
                        ->where('set_fees_amount_student_id', $assignment->id),
                ];
            })
            : collect();

        $feeCollections = $this->whenLoaded('feeCollections')
            ? $this->feeCollections->map(function ($collection) {

                return [
                    'fees_id' => $collection->fees_id,
                    'amount' => $collection->amount,
                    'paymentMode' => $collection->paymentMode,
                    'fees_id' => $collection->fees_id,
                    'type' => 'collection',
                    'collectionFeesInstallmentStudent' => $collection->collectionFeesInstallmentStudent,
                ];
            })
            : collect();

        $formalFeeCollections = $this->whenLoaded('formalFeeCollections')
            ? $this->formalFeeCollections->map(function ($collection) {

                return [
                    'fees_id' => $collection->fees_id,
                    'amount' => $collection->amount,
                    'paymentMode' => $collection->paymentMode,
                    'fees_id' => $collection->fees_id,
                    'type' => 'collection',
                    'collectionFeesInstallmentStudent' => $collection->collectionFeesInstallmentStudent,
                ];
            })
            : collect();

        $feesData = [];
        $is_discount = false;
        $total_amount = 0;
        $collect_amount = 0;
        $due_amount = 0;
        $total_discount = 0;

        $installMentNewDataArray = [];

        $summery_total = 0;
        $summery_paid = 0;
        $summery_due = 0;

        foreach ($fees_type as $fees) {

            $fees_id = $fees->fees_type_assign_school_id;
            $type_of_fees_type = $fees->type_of_fees_type;

            $assignmentsForFees = $feeAssignments->filter(fn($assignment) => $assignment['fees_id'] == $fees_id);

            $collectionsForFees = $feeCollections->filter(fn($collection) => $collection['fees_id'] == $fees_id);
            if ($collectionsForFees->isEmpty()) {
                $collectionsForFees = $formalFeeCollections->filter(fn($collection) => $collection['fees_id'] == $fees_id);
            }

            $totalAmount = $assignmentsForFees->sum('amount');

            $totalDiscount = $assignmentsForFees->sum('discount');

            if ($totalDiscount > 0) {
                $is_discount = true;
            }

            $collectAmount = $collectionsForFees->sum('amount');

            $dueAmount = $totalAmount - $totalDiscount - $collectAmount;

            $feesData[] = [
                'fees_id' => $fees_id,
                'amount' => $totalAmount,
                'discount' => $totalDiscount,
                'collect_amount' => $collectAmount,
                'due_amount' => $dueAmount,
                'fee_type_name' => $fees->feestype->name ?? '',
                'type_of_fees_type' => $type_of_fees_type,
            ];
            
            
            $summery_total += $totalAmount;
            $summery_paid += $collectAmount;
            $summery_due += $dueAmount;

            if ($type_of_fees_type == 1) {

                $assignInst = $assignmentsForFees->flatMap(fn($assignment) => $assignment['assignmentFeesInstallmentStudent'])->toArray();

                $collectInstallment = $collectionsForFees->flatMap(fn($collection) => $collection['collectionFeesInstallmentStudent'])->toArray();

                $totalDiscountAssigned = $totalDiscount;
                $totalDiscountUsed = collect($collectInstallment)->sum('discount');

                $remainingDiscount = max(0, $totalDiscountAssigned - $totalDiscountUsed);

                $Installment = collect($Installment)->reverse()->values();

                foreach ($Installment as $inst) {

                    $late_fees_installment = collect($late_fees_record)
                        ->where('installment_id', $inst['installment_id'])
                        ->first();

                    $late_fee_amount = 0;

                    if ($late_fees_installment && $late_fees_installment->is_late) {
                        $late_fee_amount = ($late_fees_installment->late_fee ?? 0) * ($late_fees_installment->late_days ?? 0);
                    }

                    $installmentId = $inst['installment_id'];

                    $instAssign = collect($assignInst)
                        ->where('installment_id', $installmentId)
                        ->first();

                    $amount = $instAssign['amount'] ?? 0;

                    $instCollection = collect($collectInstallment)
                        ->where('installment_id', $installmentId);

                    $paid_amount = $instCollection->sum('amount') ?? 0;

                    $used_discount = $instCollection->sum('discount') ?? 0;

                    $due = max(0, $amount - ($paid_amount + $used_discount));

                    $discount_applied = 0;

                    if ($due > 0 && $remainingDiscount > 0) {
                        $discount_applied = min($due, $remainingDiscount);
                        $due -= $discount_applied;
                        $remainingDiscount -= $discount_applied;
                    }

                    $installMentNewDataArray[] = [
                        'installment_id' => $installmentId,
                        'name' => $inst['name'],
                        'amount' => $amount,
                        'paid_amount' => $paid_amount,
                        'used_discount' => $used_discount,
                        'parent_discount_applied' => $discount_applied,
                        'due' => $due,
                        'due_late_fee' => $due > 0 ? $late_fee_amount : 0,
                        'due_amount' => $due > 0 ? $late_fee_amount : 0,
                        'due_date' => optional($late_fees_installment)->due_date ?? '',
                    ];
                }
            }

            $total_amount += $totalAmount;
            $collect_amount += $collectAmount;
            $due_amount += $dueAmount;
            $total_discount += $totalDiscount;
        }

        $installments = collect($installMentNewDataArray)
            ->groupBy('installment_id')
            ->map(function ($item) {

                $maxDueLateFee = $item->max('due_late_fee');

                return [
                    'installment_id' => $item->first()['installment_id'],
                    'amount' => $item->sum('amount') - $item->sum('used_discount'),
                    'paid_amount' => $item->sum('paid_amount'),
                    'used_discount' => $item->sum('used_discount'),
                    'parent_discount_applied' => $item->sum('parent_discount_applied'),
                    'due' => $item->sum('due'),
                    'due_late_fee' => $maxDueLateFee,
                    'due_amount' => $maxDueLateFee,
                    'due_date' => $item->first()['due_date'],
                    'name' => $item->first()['name'],
                ];

            })
            ->reverse()
            ->values()
            ->toArray();

        /**
         * Recent Transactions
         */

        $recent_transactions = collect($feeCollections)
            ->flatMap(function ($collection) {

                return collect($collection['collectionFeesInstallmentStudent'] ?? [])
                    ->map(function ($item) use ($collection) {

                        return [
                            'date' => $item->created_at ?? '',
                            'amount' => (float) $item->amount,
                            'discount' => (float) $item->discount,
                            'late_fee' => (float) $item->late_fees,
                            'payment_type' => $item->payment_type ?? '',
                            'fees_id' => $collection['fees_id'] ?? null,
                            'paymentMode' => config('master.PaymentMode')[$collection['paymentMode']] ?? null,
                            'fees_type' => $collection['fees_id'] ? DB::table('fees_types')->where(['id'=>$collection['fees_id'], 'status'=> 1])->first()->name: null,
                        ];
                    });
            })
            ->sortByDesc('date')
            ->take(5)
            ->values();

        return [

            'id' => $this->id,
            'student_id' => $this->id,
            'name' => $this->name,
            'father_name' => $this->father_name,
            'mother_name' => $this->mother_name,
            'session_name' => $this->session_name,

            'class_name' => getSchoolByClassSectionName($this->class_id, $this->section_id, $this->school_id),

            'roll_no' => $this->roll_no,
            'sr_no' => $this->sr_no_auto_start,
            'dob' => $this->dob,

            'class_id' => $this->class_id,
            'section_id' => $this->section_id,
            'admission_year' => $this->admission_year,
            'school_id' => $this->school_id,

            'fee_assignments' => $feesData,

            'is_discount' => $is_discount,

            'total_amount' => $total_amount,
            'collect_amount' => $collect_amount,
            'due_amount' => $due_amount,
            'total_discount' => $total_discount,

            'installment' => $installments,

            'feeCollections' => $feeCollections,

            'recent_transactions' => $recent_transactions,

            'summery' => [
                'total' => $summery_total ?? 0,
                'paid' => $summery_paid ?? 0,
                'due' => $summery_due ?? 0
            ]

        ];
    }
}