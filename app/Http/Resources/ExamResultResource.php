<?php

namespace App\Http\Resources;

use App\Enums\{ExamAllType,ResultType};
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Request;

class ExamResultResource extends JsonResource
{
    public function toArray($request)
    {
        $marks = (int) $this->marks;
        // $max = (int) $this->maxMark->max_marks ?? 0;
        $max = (int) $this->max_marks;

        $percentage = $max > 0 ? round(($marks / $max) * 100) : 0;

        return [
            'subject_id' => $this->subject_id,
            'type' => ResultType::nameById($this->type) ?? '',
            'subject_name' => ucfirst($this->name) ?? '',
            'subject_type' => ExamAllType::nameById($this->exam_type) ?? '',
            'marks' => "{$marks}/{$max}",
            'percentage' => $percentage . '%',
            'marks_value' => $marks,
            'max_marks' => $max,
        ];
    }
}
