<?php
namespace App\Http\Requests\Backend;

use Illuminate\Foundation\Http\FormRequest;

class ExamRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Allow all users to send requests (adjust if needed)
    }

    public function rules()
    {
        if ($this->isMethod('post')) {
            return [
                'name' => 'required',
                'name.*' => 'required|string|max:255',
            ];
        } else {
            return [
                'name' => 'required|string|max:255',
            ];
        }
    }

    public function messages()
    {
        return [
            'name.required' => 'Exam name is required.',
            'name.*.required' => 'Exam name is required.',
        ];
    }
}
