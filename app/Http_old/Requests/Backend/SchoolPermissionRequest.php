<?php
namespace App\Http\Requests\Backend;

use Illuminate\Foundation\Http\FormRequest;

class SchoolPermissionRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Allow all users to send requests (adjust if needed)
    }

    public function rules()
    {
            return [
                'permission' => 'nullable|array',
                'permission.*' => 'nullable|string|max:255',
            ];
    }

    public function messages()
    {
        return [
            'permission.required' => 'Permission is required.',
            'permission.*.required' => 'Permission is required.',
        ];
    }
}
