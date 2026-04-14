<?php

namespace App\Http\Requests\School;

use Illuminate\Foundation\Http\FormRequest;

class StoreTimetableRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // agar auth logic lagana ho toh yaha kar sakte ho
    }

    public function rules(): array
    {
        return [
            'class_id'   => 'required|exists:class_assign_schools,class_id',
            'section_id' => 'required|exists:section_assign_schools,id',
            'day'        => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday',

            'timetable' => 'required|array',

            'timetable.*.subject_id' => 'required|exists:subject_assign_schools,subject_id',
            'timetable.*.from_time'  => 'required|date_format:H:i',
            'timetable.*.to_time'    => 'required|date_format:H:i|after:timetable.*.from_time',
        ];
    }

    public function messages(): array
    {
        return [
            'to_time.after' => 'End time must be greater than start time.',
        ];
    }
}