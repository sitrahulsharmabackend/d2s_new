<?php

namespace App\Http\Requests\School;

use App\Models\Classes;
use App\Models\SubjectAssignClass;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SubjectUpdateRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'subject_id' => 'required',
            'type' => 'required',
            'exam_type' => 'required',

            'class_id' => 'required|array|min:1',

            'class_id.*' => [
                'required',
                'integer',
                // Rule::unique('subject_assign_classes', 'class_id')
                //     ->where(fn ($q) => $q
                //         ->where('school_id', request('school_id'))
                //         ->where('subject_id', request('subject_id'))
                //     ),
            ],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $schoolId = $this->school_id;
            $subjectId = $this->subject_id;
            $classIds = $this->class_id;
            $type = $this->type;
            $examType = $this->exam_type;

            $existingClassIds = SubjectAssignClass::where('subject_id', $subjectId)
                ->where('school_id', $schoolId)
                ->where('type', $type)
                ->where('exam_type', $examType)
                ->pluck('class_id')
                ->toArray();

            // Check if subject already assigned to selected classes
            $existing = SubjectAssignClass::where('school_id', $schoolId)
                ->where('subject_id', $subjectId)
                ->whereIn('class_id', $classIds)
                ->whereNotIn('class_id', $existingClassIds)
                ->pluck('class_id')
                ->toArray();

            if (!empty($existing)) {
                $classNames = Classes::whereIn('id', $existing)->pluck('name')->implode(', ');
                $validator->errors()->add('class_id', "Subject already assigned to class(es): {$classNames}");
            }
        });
    }

    public function messages()
    {
        return [
            'subject_id.required' => 'Subject is required.',
            'type.required' => 'Type is required.',
            'exam_type.required' => 'Exam type is required.',

            'class_id.required' => 'Please select at least one class.',
            'class_id.array' => 'Invalid class selection.',
            'class_id.min' => 'Please select at least one class.',

            'class_id.*.required' => 'Class is required.',
            'class_id.*.integer' => 'Invalid class selected.',
            'class_id.*.unique' => 'This subject is already assigned to one of the selected classes.',
        ];
    }
}
