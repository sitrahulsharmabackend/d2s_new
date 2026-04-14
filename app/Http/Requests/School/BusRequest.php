<?php
namespace App\Http\Requests\School;

use Illuminate\Foundation\Http\FormRequest;

class BusRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Allow all users to send requests (adjust if needed)
    }

    public function rules()
    {
        return [
            'name' => 'required|string|min:2|max:30',
            'bus_number' => 'required|string|min:2|max:30',
            'capacity' => 'required',
            'driver_name' => 'required|min:2|max:30',
            'driver_contact_number' => 'nullable|numeric|digits_between:10,12',
            'description' => 'nullable|string|max:100',
        ];
    }

    public function messages()
{
    return [
        'name.required' => 'Name is required.',
        'name.min' => 'Name must be at least 2 characters.',
        'name.max' => 'Name should not exceed 30 characters.',

        'bus_number.required' => 'Bus number is required.',
        'bus_number.min' => 'Bus number must be at least 2 characters.',
        'bus_number.max' => 'Bus number should not exceed 30 characters.',

        'capacity.required' => 'Capacity is required.',

        'driver_name.required' => 'Driver name is required.',
        'driver_name.min' => 'Driver name must be at least 2 characters.',
        'driver_name.max' => 'Driver name should not exceed 30 characters.',

        'driver_contact_number.numeric' => 'Driver contact number must be a valid number.',
        'driver_contact_number.digits_between' => 'Driver contact number must be between 10 and 12 digits.',

        'description.max' => 'Description should not exceed 100 characters.',
    ];
}

}
