<?php
namespace App\Http\Requests\School;

use Illuminate\Foundation\Http\FormRequest;

class ExamSyllabusRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'description' => 'required',
            'class' => request('method_form','ADD') !== 'EDIT' ? 'required' : 'nullable',
            'title' => 'required|max:150'
        ];
    }

    public function messages()
    {
        return [
            'description.required' => 'Description is required.',
            'class.required' => 'Class is required.',
            'title.required' => 'Title is required.',
            'title.max' => 'Title should not exceed 150 characters.',
        ];
    }
}
