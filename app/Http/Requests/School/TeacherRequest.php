<?php
namespace App\Http\Requests\School;

use Illuminate\Foundation\Http\FormRequest;

class TeacherRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Allow all users to send requests (adjust if needed)
    }

    public function rules()
    {
        return [
            'first_name' => 'required|string|max:30',
            'last_name' => 'nullable|string|max:30',
            'username' => request('method_form') !== 'EDIT' ? 'required|unique:teachers,username|max:100' : 'nullable',
            'role_id' => 'required|numeric',
            'class' => 'nullable|array|max:10',
            'dob' => 'nullable|date',
            // 'email' => 'required|email|max:50|unique:users,email,' . $this->route('teacher'),
            'email' => request('method_form') !== 'EDIT'
        ? 'required|email|max:50|unique:users,email'
        : 'required|email|max:50|unique:users,email,' .request('id') . ',id',
            'contact' => request('method_form') !== 'EDIT' ? 'required|numeric|digits_between:10,15' : 'nullable',
            'address' => 'nullable|string|max:100',
            // 'password' => request('method_form') !== 'EDIT' ? 'required|string|min:8|max:50' : 'nullable|string|min:8|max:50',
        ];
    }

    public function messages()
{
    return [
        'first_name.required' => 'Name is required.',
        'username.required' => 'Username is required.',
        'first_name.max' => 'Name should not exceed 30 characters.',
        'role_id.required' => 'Member type is required.',
        'last_name.required' => 'Last Name is required.',
        'last_name.max' => 'Last Name should not exceed 30 characters.',
        'dob.required' => 'DOB is required.',
        'dob.date' => 'Invalid Date format.',
        'email.email' => 'Please enter a valid email address.',
        'email.max' => 'Email should not exceed 50 characters.',
        'contact.required' => 'Contact Number is required.',
        'contact.max' => 'Contact Number should not exceed 15 digits.',
        'address.required' => 'Address is required.',
        'address.max' => 'Address should not exceed 100 characters.',
    ];
}

}
