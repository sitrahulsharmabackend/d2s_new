<?php

namespace App\Http\Resources;

use App\Enums\SubjectType;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Request;
use App\Models\{Homework};

class HomeworkTeacherResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $homework_date = request('date') ?? now();
        $school_id = request('request_school_id');
        $is_homework = Homework::whereDate('homework_date', $homework_date)
            ->where('class_id', $this->class_id)
            ->where('section_id', $this->section_id)
            ->where('subject_id', $this->subject_id)
            ->where('school_id', $school_id)
            ->first();
            $description  = '';
            if($is_homework){
                $description = $is_homework->description ?? NULL;
                $homework_date = $is_homework->homework_date;
            }
        return [
            // 'class_id'     => $this->class_id,
            'subject_id'   => $this->subject_id,
            // 'section_id'   => $this->section_id, // can be null
            'type' => SubjectType::nameById($this->type),  // homework type
            'exam_type' => $this->exam_type,
            'subject_name' => $this->subject_name,
            'homework_date' => $homework_date,
            'description' => $description,
        ];
    }
}
