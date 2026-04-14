<?php 
namespace App\Http\Requests\Backend;

use Illuminate\Foundation\Http\FormRequest;

class StateRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Allow all users to send requests (adjust if needed)
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'State name is required.',
        ];
    }
}
