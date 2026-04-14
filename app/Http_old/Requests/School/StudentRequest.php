<?php
namespace App\Http\Requests\School;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class StudentRequest extends FormRequest
{
    public function authorize()
    {
        return true;  // Allow all users to send requests (adjust if needed)
    }

    public function rules()
    {
        $classSection = explode('_', request('class'));
        $classOnly = $classSection[0] ?? null;
        $sectionOnly = $classSection[1] ?? null;
        $school_id = session('school_id') ?? 0;
        // return [
        //     'registration_type' => 'required|string|max:20',
        //     'name' => 'required|string|max:30',
        //     'father_name' => 'required|string|max:30',
        //     'mother_name' => 'required|string|max:30',
        //     'class' => 'required|string|max:10',
        //     'gender' => 'required|string|max:10',
        //     'dob' => 'required|date',
        //     'email' => $this->isMethod('post')
        //     ? 'nullable|email|max:50|unique:students,email'
        //     : 'nullable|email|max:50|unique:students,email,' . $this->route('student'),
        //     'contact_no' => 'required|string|max:12',
        //     'alternate_contact_no' => 'nullable|string|max:15',
        //     'address' => 'required|string|max:100',
        //     'description' => 'nullable|string|max:100',
        //     'social_category' => 'required|string|max:50',
        //     'rural_urban' => 'required|string|max:50',
        //     'rte_non_rte' => 'required|string|max:50',
        //     'religion' => 'required|string|max:50',
        //     'doa' => 'required|date',
        //     'admission_year' => 'required|string|max:50',
        //     'aadhar_no' => 'nullable|digits:12',
        //     'pan_no' => 'nullable|string|regex:/[A-Z]{5}[0-9]{4}[A-Z]{1}/',

        //     // 'document1' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
        //     // 'document2' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
        //     // 'document3' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
        //     // 'document4' => 'nullable|file|mimes:pdf,jpg,png|max:2048',

        //     // 'previous_school' => 'nullable|string|max:50',
        //     // 'passing_year' => 'nullable|string|max:6',
        //     // 'previous_class' => 'nullable|string|max:20',
        //     // 'passing_percentage' => 'nullable|numeric|min:0|max:100',
        // ];
        $rules = [
            'registration_type' => 'required|string|max:20',
            'name' => 'required|string|max:30',
            'father_name' => 'required|string|max:30',
            'mother_name' => 'nullable|string|max:30',
            'class' => 'required|string|max:100',
            'gender' => 'required|string|max:10',
            'dob' => 'required|date',
            'email' => $this->isMethod('post')
                ? 'nullable|email|max:50|unique:students,email'
                : 'nullable|email|max:50|unique:students,email,' . $this->route('student'),
            // 'contact_no' => 'nullable|numeric|digits:10',
            'alternate_contact_no' => 'nullable|numeric|digits:10',
            'address' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:100',
            'social_category' => 'nullable|string|max:50',
            'rural_urban' => 'nullable|string|max:50',
            'rte_non_rte' => 'nullable|string|max:50',
            'religion' => 'nullable|string|max:50',
            'doa' => 'nullable|date',
            'admission_year' => 'nullable|string|max:50',
            'aadhar_no' => 'nullable|numeric|digits:12|unique:students,aadhar_no',
            'appar_id' => 'nullable|unique:students,appar_id',
            'pan_no' => 'nullable|string|regex:/[A-Z]{5}[0-9]{4}[A-Z]{1}/|unique:students,pan_no',
        ];

        $rules['contact_no'] = [
            'required',
            'numeric',
            'digits:10',
            Rule::unique('students', 'contact_no')
                ->where(function ($query) use ($classOnly, $school_id) {
                    return $query->where('class_id', $classOnly)
                                 ->where('school_id', $school_id);
                })
                ->ignore($this->route('student')),
        ];

        if (request('registration_type') == 'Admission') {
            $rules['email'] = $this->isMethod('post')
                ? 'nullable|email|max:50|unique:students,email'
                : 'nullable|email|max:50|unique:students,email,' . $this->route('student');

            $rules['doa'] = 'required|date';
            $rules['rte_non_rte'] = 'required';
            $rules['blood_group'] = 'nullable';

         
            $rules['aadhar_no'] = [
                'nullable',
                'numeric',
                'digits:12',
                Rule::unique('students')->where(function ($query) use ($classOnly, $school_id) {
                    return $query
                        ->where('class_id', $classOnly)
                        ->where('school_id', $school_id);
                })->ignore($this->route('student')),
            ];

            $rules['pan_no'] = [
                'nullable',
                'string',
                'regex:/[A-Z]{5}[0-9]{4}[A-Z]{1}/',
                Rule::unique('students')->where(function ($query) use ($classOnly, $school_id) {
                    return $query
                        ->where('class_id', $classOnly)
                        ->where('school_id', $school_id);
                })->ignore($this->route('student')),
            ];
            $rules['appar_id'] = [
                'nullable',
                'digits:12',
                Rule::unique('students')->where(function ($query) use ($classOnly, $sectionOnly, $school_id) {
                    return $query
                        ->where('class_id', $classOnly)
                        ->where('school_id', $school_id);
                })->ignore($this->route('student')),
            ];
            $rules['roll_no'] = [
                'nullable',
                'numeric',
                Rule::unique('students')->where(function ($query) use ($classOnly, $sectionOnly, $school_id) {
                    return $query
                        ->where('class_id', $classOnly)
                        ->where('school_id', $school_id);
                })->ignore($this->route('student')),  // Only for update, safe to include
            ];
            $rules['allot_type'] = 'nullable';
            $rules['admission_year'] = 'required';

            // $rules['admission_fees'] = 'required|numeric|min:1|max:500000';
            // $rules['exam_fees'] = 'required|numeric|min:1|max:500000';
            $rules['photo'] = $this->isMethod('post') ? [
                'nullable',
                'image',
                // 'mimes:jpg,png,jpeg,gif,svg',
                // 'dimensions:min_width=100,min_height=100,max_width=1000,max_height=1000',
                'max:2048'
               ] : 'nullable';
            $rules['document'] = $this->isMethod('post') ? 'nullable' : 'nullable';
            $rules['document_type'] = $this->isMethod('post') ? 'nullable' : 'nullable';
            $rules['document.*'] = $this->isMethod('post') ? 'nullable' : 'nullable';
            $rules['document_type.*'] = $this->isMethod('post') ? 'nullable' : 'nullable';
        } else {
            $rules['enquiry_reg_fees'] = 'required|numeric|min:1|max:50000';
           
        }
        
        return $rules;
    }

    public function messages()
    {
        return [
            'registration_type.required' => 'Registration Type is required.',
            'name.required' => 'Student Name is required.',
            'name.max' => 'Student Name should not exceed 30 characters.',
            'father_name.required' => "Father's Name is required.",
            'father_name.max' => "Father's Name should not exceed 30 characters.",
            'mother_name.required' => "Mother's Name is required.",
            'mother_name.max' => "Mother's Name should not exceed 30 characters.",
            'class.required' => 'Class is required.',
            'gender.required' => 'Gender is required.',
            'religion.required' => 'Religion is required.',
            'dob.required' => 'DOB is required.',
            'dob.date' => 'Invalid Date format.',
            'email.email' => 'Please enter a valid email address.',
            'email.max' => 'Email should not exceed 255 characters.',
            'contact_no.required' => 'Contact Number is required.',
            'contact_no.max' => 'Contact Number should not exceed 10 digits.',
            'alternate_contact_no.max' => 'Alternate Contact Number should not exceed 10 digits.',
            'address.required' => 'Address is required.',
            'address.max' => 'Address should not exceed 100 characters.',
            'description.max' => 'Description should not exceed 10 characters.',
            'social_category.required' => 'Social Category is required.',
            'admission_year.required' => 'Admission Year is required.',
            'doa.required' => 'DOA Year is required.',
            'doa.date' => 'Invalid Date format.',
            'aadhar_no.digits' => 'Aadhar Number must be exactly 12 digits.',
            'rural_urban.required' => 'Rural/Urban  is required.',
            'rte_non_rte.required' => 'RTE/NON RTE  is required.',
            'pan_no.required' => 'PAN Number is required.',
            'pan_no.regex' => 'Invalid PAN format. Example: ABCDE1234F.',
            'document1.mimes' => 'Only PDF, JPG, and PNG files are allowed for Document 1.',
            'document1.max' => 'Document 1 should not exceed 2MB.',
            'document2.mimes' => 'Only PDF, JPG, and PNG files are allowed for Document 2.',
            'document2.max' => 'Document 2 should not exceed 2MB.',
            'document3.mimes' => 'Only PDF, JPG, and PNG files are allowed for Document 3.',
            'document3.max' => 'Document 3 should not exceed 2MB.',
            'document4.mimes' => 'Only PDF, JPG, and PNG files are allowed for Document 4.',
            'document4.max' => 'Document 4 should not exceed 2MB.',
            'previous_school.max' => 'Pre-School Name should not exceed 50 characters.',
            'passing_year.max' => 'Passing Year should not exceed 6 characters.',
            'previous_class.max' => 'Previous Class should not exceed 20 characters.',
            'passing_percentage.numeric' => 'Passing Percentage must be a number.',
            'passing_percentage.min' => 'Passing Percentage cannot be less than 0.',
            'passing_percentage.max' => 'Passing Percentage cannot be more than 100.',
        ];
    }
}
