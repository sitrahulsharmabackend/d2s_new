<?php
namespace App\Http\Requests\Backend;

use Illuminate\Foundation\Http\FormRequest;

class SessionRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Allow all users to send requests (adjust if needed)
    }

    /**
     * Merge session value into name before validation
     */
    protected function prepareForValidation()
    {
        if ($this->has('session')) {
            $this->merge([
                'name' => $this->input('session')
            ]);
        }
    }
    public function rules()
    {

        if ($this->isMethod('post')) {
             return [
                'name' => 'required|string|max:255',
            ];
            // return [
            //     'name' => 'required|array',
            //     'name.*' => 'required|string|max:255'
            // ];
        } else {
            return [
                'name' => 'required|string|max:255',
            ];
        }
    }

    public function messages()
{
    return [
        'name.required' => 'Session name is required.',
        'name.*.required' => 'Session name is required.',
        'name.string' => 'Session name must be a string.',
        'name.max' => 'Session name not exceed 255 characters.',
    ];
}
}
