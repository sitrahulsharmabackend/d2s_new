<?php
namespace App\Http\Requests\School;

use Illuminate\Foundation\Http\FormRequest;

class LateFeeRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }


    public function rules(): array
    {
        return [
            'class_id' => 'required|exists:classes,id',
            // due_date[class_id][installment_id] => required date
            'due_date' => 'required|array',
            'due_date.*.*' => 'required|date',
            // late_fee[class_id][installment_id] => required numeric min 0
            'late_fee' => 'required|array',
            'late_fee.*.*' => 'required|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'class_id.required' => 'Class is required.',
            'class_id.exists' => 'Selected class is invalid.',
            'due_date.*.*.required' => 'Due date is required for each installment.',
            'due_date.*.*.date' => 'Due date must be a valid date.',
            'late_fee.*.*.required' => 'Late fee is required for each installment.',
            'late_fee.*.*.numeric' => 'Late fee must be a number.',
            'late_fee.*.*.min' => 'Late fee must be at least 0.',
        ];
    }

}
