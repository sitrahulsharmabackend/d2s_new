<?php
namespace App\Http\Requests\School;

use Illuminate\Foundation\Http\FormRequest;

class FeesRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'date' => 'required|date',
            // .'|after_or_equal:' . \Carbon\Carbon::today()->toDateString(),
            // 'amount' => 'required|numeric|min:1|max:100000',
            'student_id' => 'required|exists:student_envelopes,id',
            'class_id' => 'required',
            'description'=>'nullable|max:100'
        ];
    }

    public function messages()
    {
        return [
            'date.required' => 'Date is required.',
            'amount.required' => 'Fees amount is required.',
            'amount.numeric' => 'Fees amount must be a valid number.',
            'amount.min' => 'Fees amount must be at least 1.',
            'amount.max' => 'Fees amount should not exceed 100,000.',
            'student_id.required' => 'Student is required.',
            'student_id.exists' => 'The selected student does not exist.',
            'class_id.required' => 'Class is required.',
        ];
    }

}
