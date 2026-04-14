<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AttendanceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'roll_no'     => $this->roll_no,
            'student_name'=> $this->name,
            'father_name' => $this->father_name,
            'contact_no'  => $this->contact_no,
            'attendance' => $this->attendance->first()?->status ?? '',
        ];
    }
}
