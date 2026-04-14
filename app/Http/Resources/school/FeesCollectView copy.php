<?php

namespace App\Http\Resources\school;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Request;

class FeesCollectView extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $fees_type = $this->additional['fees_type'] ?? collect();

        $feesRepository = app(\App\Repositories\School\FeesRepository::class);
        $fees_type = $feesRepository->getFeesTypeByClass($this->class_id, $this->section_id);

        $late_fees_record = $this->additional['late_fees_record'] ?? collect();
        $Installment = $this->additional['Installment'] ?? [];

        $feeAssignments = $this->whenLoaded('feeAssignments')
            ? $this->feeAssignments->map(function ($assignment) {
                return [
                    'fees_id' => $assignment->fees_id,
                    'amount' => $assignment->amount,
                    'discount' => $assignment->discount,
                    'assignment_installment_id' => $assignment->installment_id,
                    'type' => 'assignment',
                ];
            })
            : [];

        $feeCollections = $this->whenLoaded('feeCollections') ? $this->feeCollections->map(function ($collection) {
            return [
                'fees_id' => $collection->fees_id,
                'amount' => $collection->amount,
                'type' => 'collection',
                'collectionFeesInstallmentStudent' => $collection->collectionFeesInstallmentStudent,
            ];
        }) : [];

        $feeAssignmentsInstallments = $this->whenLoaded('installments') ? $this->installments : [];
        $installmentCollection = $this->whenLoaded('installmentCollection') ? $this->installmentCollection : [];

        $installments = collect($Installment)->map(function ($item) use ($late_fees_record, $feeAssignmentsInstallments, $installmentCollection) {
            $late_fees_installment = collect($late_fees_record)->where('installment_id', $item['installment_id'])->first();
            $late_fee_amount = 0;
            if ($late_fees_installment && $late_fees_installment->is_late) {
                $late_fee_amount = $late_fees_installment->late_fee ?? 0;
                // $late_fee_amount = $late_fee_amount * $late_fees_installment->late_days;
            }

            $amount = collect($feeAssignmentsInstallments)->where('installment_id', $item['installment_id'])->sum('amount');
            $is_collect = collect($installmentCollection)->where('installment_id', $item['installment_id']);
            $due = $is_collect->sum('amount');
            $late_fee = $is_collect->sum('late_fees');
            $is_amount = true;
            if($is_collect->count() > 0){
                $is_amount =false;
            }

            $item['amount'] = $amount;
            $item['due'] = $due;
            $item['due_late_fee'] = $late_fee;

            $item['due_amount'] = $late_fee_amount;
            $item['due_date'] = $late_fees_installment->due_date ?? '';
            return $item;
        });

        $feesData = [];
        $is_discount = false;
        $total_amount = 0;
        $collect_amount = 0;
        $due_amount = 0;
        $total_discount = 0;
        foreach ($fees_type as $fees) {
            $fees_id = $fees->fees_type_assign_school_id;
            $type_of_fees_type = $fees->type_of_fees_type;
            $assignmentsForFees = $feeAssignments->filter(function ($assignment) use ($fees_id) {
                return $assignment['fees_id'] == $fees_id;
            });

            // Process fee collections (for the current fees_id)
            $collectionsForFees = $feeCollections->filter(function ($collection) use ($fees_id) {
                return $collection['fees_id'] == $fees_id;
            });


            // Calculate the total amount and discount for this fees_id
            $totalAmount = $assignmentsForFees->sum('amount');

            $totalDiscount = 0;
            if ($type_of_fees_type != 1) {  // if type is installment
                $totalDiscount = $assignmentsForFees->sum('discount');
            }

            if ($totalDiscount > 0) {
                $is_discount = true;
            }
            $collectAmount = $collectionsForFees->sum('amount');

            $dueAmount = $totalAmount - $totalDiscount - $collectAmount;

            // Set the fees data for the current fees_id
            $feesData[$fees_id] = [
                'fees_id' => $fees_id,
                'amount' => $totalAmount,
                'discount' => $totalDiscount,
                'collect_amount' => $collectAmount,
                'due_amount' => $dueAmount,
                'fee_type_name' => $fees->feestype->name ?? '',
                'type_of_fees_type' => $type_of_fees_type,
            ];

            $total_amount += $totalAmount;
            $collect_amount += $collectAmount;
            $due_amount += $dueAmount;
            $total_discount += $totalDiscount;
        }


        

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
        ];
    }
}
