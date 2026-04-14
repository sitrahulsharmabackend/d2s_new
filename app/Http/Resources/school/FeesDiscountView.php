<?php

namespace App\Http\Resources\school;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Request;

class FeesDiscountView extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $fees_type = $this->additional['fees_type'] ?? collect();
        $fees_type_request = request('fees_type') ?? '';
        if (!empty($fees_type_request)) {
            $fees_type = $fees_type->filter(function ($item) use ($fees_type_request) {
                return $item->fees_type_assign_school_id == $fees_type_request;
            });
        }
        $getFeesAmountClass = $this->additional['getFeesAmountClass'] ?? collect();
        $getFeesAmountClass = $getFeesAmountClass->map(function ($collection) {
            return [
                'fees_id' => $collection->fees_id,
                'amount' => $collection->amount,
                'class_fees_id' => $collection->id,
            ];
        });
        $feeAssignments = $this->whenLoaded('feeAssignments')
            ? $this->feeAssignments->map(function ($assignment) {
                return [
                    'fees_id' => $assignment->fees_id,
                    'amount' => $assignment->amount,
                    'discount' => $assignment->discount,
                    'type' => 'assignment',
                ];
            })
            : [];

        $feeCollections = $this->whenLoaded('feeCollections') ? $this->feeCollections->map(function ($collection) {
            return [
                'fees_id' => $collection->fees_id,
                'amount' => $collection->amount,
                'type' => 'collection',
            ];
        }) : [];
        $feesData = [];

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

            $collectionsForFeesAmountClass = $getFeesAmountClass->filter(function ($collection) use ($fees_id) {
                return $collection['fees_id'] == $fees_id;
            });

            // Calculate the total amount and discount for this fees_id
            $totalAmount = $assignmentsForFees->sum('amount');
            $totalDiscount = $assignmentsForFees->sum('discount');
            $collectAmount = $collectionsForFees->sum('amount');
            $collectClassAmount = $collectionsForFeesAmountClass->sum('amount');

            $dueAmount = $totalAmount - $totalDiscount - $collectAmount;

            // Set the fees data for the current fees_id
            $feesData[$fees_id] = [
                'fees_id' => $fees_id,
                'amount' => $totalAmount,
                'discount' => $totalDiscount,
                'collect_amount' => $collectAmount,
                'due_amount' => $dueAmount,
                'collect_class_amount' => $collectClassAmount,
                'fee_type_name' => $fees->feestype->name ?? '',  // Assuming you have this in `fees_type`
                'type_of_fees_type' => $type_of_fees_type,
            ];
        }

        return [
            'id' => $this->id,
            'student_id' => $this->id,
            'name' => $this->name,
            'father_name' => $this->father_name,
            'class_id' => $this->class_id,
            'section_id' => $this->section_id,
            'admission_year' => $this->admission_year,
            'school_id' => $this->school_id,
            'fee_assignments' => $feesData,
            // 'fees_type' => $fees_type,
        ];
    }
}
