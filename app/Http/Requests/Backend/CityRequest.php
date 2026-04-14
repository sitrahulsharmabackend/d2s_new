<?php 
namespace App\Http\Requests\Backend;

use Illuminate\Foundation\Http\FormRequest;

class CityRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Allow all users to send requests (adjust if needed)
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'state_id' => 'required|numeric',
            
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Name is required.',
            'state_id.required' => 'State name is required.',
        ];
    }
}
