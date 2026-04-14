<?php
namespace App\Http\Requests\School;

use Illuminate\Foundation\Http\FormRequest;

class NotificationTemplatesRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required|max:50',
            'message' => 'required'
        ];
    }

    public function messages()
    {
        return [
            'message.required' => 'Message is required.',
            'name.required' => 'Name is required.',
            'name.max' => 'Name should not exceed 50 characters.',
            // 'name.string' => 'Name should not exceed 30 characters.',
        ];
    }
}
