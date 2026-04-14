<?php

namespace App\Http\Requests\School;

use Illuminate\Foundation\Http\FormRequest;

class HostelRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules()
    {
        // if ($this->isMethod('post')) {
        //     return [
        //         'name' => 'required|array',
        //         'hostel_no' => 'required|array',
        //         'warden_name' => 'required|array',

        //         'name.*' => 'required|string|min:2|max:30',
        //         'hostel_no.*' => 'required|string|min:1|max:30',
        //         'warden_name.*' => 'required|string|min:1|max:30',
        //     ];
        // }

        return [
            'name' => 'required|string|min:2|max:30',
            'hostel_no' => 'required|string|min:1|max:30',
            'warden_name' => 'required|string|min:1|max:30',
        ];
    }

    /**
     * Get the custom error messages for validation rules.
     */
    public function messages()
    {
        return [
            // POST - array items
            'name.required' => 'Name is required.',
            'name.*.required' => 'Each Name is required.',
            'name.*.min' => 'Each Name must be at least 2 characters.',
            'name.*.max' => 'Each Name should not exceed 30 characters.',

            'hostel_no.required' => 'Hostel No is required.',
            'hostel_no.*.required' => 'Each Hostel No is required.',
            'hostel_no.*.min' => 'Each Hostel No must be at least 1 character.',
            'hostel_no.*.max' => 'Each Hostel No should not exceed 30 characters.',


            'warden_name.required' => 'Warden Name is required.',
            'warden_name.*.required' => 'Each Warden Name is required.',
            'warden_name.*.min' => 'Each Warden Name must be at least 2 characters.',
            'warden_name.*.max' => 'Each Warden Name should not exceed 30 characters.',

            // Non-POST (single)
            'warden_name.min' => 'Warden Name must be at least 2 characters.',
            'warden_name.max' => 'Warden Name should not exceed 30 characters.',

            'name.min' => 'Name must be at least 2 characters.',
            'name.max' => 'Name should not exceed 30 characters.',

            'hostel_no.min' => 'Hostel No must be at least 1 character.',
            'hostel_no.max' => 'Hostel No should not exceed 30 characters.',
        ];
    }
}
