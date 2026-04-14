<?php

namespace App\Http\Requests\School;

use Illuminate\Foundation\Http\FormRequest;

class BusRouteRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize()
    {
        return true; // Allow all users. Adjust if needed for auth logic.
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules()
    {
        // if ($this->isMethod('post')) {
        //     return [
        //         'routename' => 'required|array',
        //         'routedetail' => 'required|array',
        //         'routefare' => 'required|array',

        //         'routename.*' => 'required|string|min:2|max:30',
        //         'routedetail.*' => 'required|string|min:2|max:100',
        //         'routefare.*' => 'required|numeric', // Assuming fare should be numeric
        //     ];
        // }

        return [
            'routename' => 'required|string|min:2|max:30',
            'routedetail' => 'required|string|min:2|max:100',
            'routefare' => 'required|numeric',
        ];
    }

    /**
     * Get the custom messages for validator errors.
     */
    public function messages()
    {
        return [
            // POST - array fields
            'routename.required' => 'Route Name is required.',
            'routename.*.required' => 'Each Route Name is required.',
            'routename.*.min' => 'Each Route Name must be at least 2 characters.',
            'routename.*.max' => 'Each Route Name should not exceed 30 characters.',

            'routedetail.required' => 'Route Detail is required.',
            'routedetail.*.required' => 'Each Route Detail is required.',
            'routedetail.*.min' => 'Each Route Detail must be at least 2 characters.',
            'routedetail.*.max' => 'Each Route Detail should not exceed 100 characters.',

            'routefare.required' => 'Route fare is required.',
            'routefare.*.required' => 'Each Route fare is required.',
            'routefare.*.numeric' => 'Each Route fare must be a valid number.',

            // Non-POST (edit/update) - single string fields
            'routename.min' => 'Route Name must be at least 2 characters.',
            'routename.max' => 'Route Name should not exceed 30 characters.',
            'routedetail.min' => 'Route Detail must be at least 2 characters.',
            'routedetail.max' => 'Route Detail should not exceed 100 characters.',
            'routefare.numeric' => 'Route fare must be a valid number.',
        ];
    }
}
