<?php
namespace App\Http\Requests\Backend;

use Illuminate\Foundation\Http\FormRequest;

class SchoolRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Allow all users to send requests (adjust if needed)
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:100',
            'username' => request('method_form') !== 'EDIT'  ? 'required|unique:users,username'  : 'nullable',
            'email' => request('method_form') !== 'EDIT'  ? 'required|email|string|max:100|unique:users,email'  :'required|email|string|max:100|unique:schools,email,' . request('id'),
            'contact_no' => 'nullable|numeric|digits_between:10,15',
            'state' => 'required|numeric',
            'city' => 'required|numeric',
            'password' => request('method_form') !== 'EDIT' ? 'required|min:8|max:50' : 'nullable|min:8|max:50',
            'cpassword' => request('method_form') !== 'EDIT' ? 'required|same:password' : 'nullable|same:password',
            'registration_fee' => 'nullable|numeric',
            'address' => 'required|string',
            // 'school_logo' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            // 'principal_sign_img' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            // 'exam_incharge_sign_img' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            // 'class_teacher_sign_img' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            // 'other_sign_img' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'School name is required.',
            'email.required' => 'Email is required.',
            'email.unique' => 'This email is already taken.',
            'contact_no.required' => 'Mobile number is required.',
            'contact_no.unique' => 'This Mobile number is already registered.',
            'password.required' => 'Password is required.',
            'cpassword.required' => 'Confirm password is required.',
            'cpassword.same' => 'Passwords do not match.',
            // 'school_logo.image' => 'School logo must be an image file.',
            // 'school_logo.mimes' => 'Only JPG, PNG, and JPEG formats are allowed.',
        ];
    }
}
