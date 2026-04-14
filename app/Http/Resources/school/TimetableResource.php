<?php

namespace App\Http\Resources\school;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TimetableResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'school_id'  => $this->school_id,
            'school_name'  => $this->school?->name,
            'class_id'   => $this->class_id,
            'class_name'   => $this->class?->classes?->name,
            'section_id' => $this->section_id,
            'section_name' => $this->section?->name,
            'subject_id' => $this->subject_id,
            'subject_name' => $this->subject?->subject?->name,
            'day'        => $this->day,
            'from_time'  => $this->from_time->format('H:i:s'),
            'to_time'    => $this->to_time->format('H:i:s'),
            'created_at' => $this->created_at?->format('d-M-Y h:i A'),
        ];
    }
}