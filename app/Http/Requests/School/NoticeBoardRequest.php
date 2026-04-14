<?php
namespace App\Http\Requests\School;

use Illuminate\Foundation\Http\FormRequest;

class NoticeBoardRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'type' => 'required|string|in:SCHOOL,STUDENT,TEACHER',
            'student_type' => 'nullable|required_if:type,STUDENT',
            'send_to.*' => 'nullable|required_if:type,TEACHER',
            'send_to_teacher.*' => 'nullable|required_unless:type,TEACHER',
            'notice_type' => 'required',
            'notice_type' => 'integer',
            // 'template_id' => 'nullable|integer',
            // 'template_id' => 'nullable|integer|exists:templates,id',
            'message' => 'required',
            'send_via' => 'required',
            'send_via.*' => 'in:NOTIFICATION_FOR_APP,ALL,TEXT_MESSAGE,WHATSAPP',
            'schedule_type' => 'required|string|in:NOW,LATER',
            'schedule_at' => 'nullable|date|required_if:schedule_type,LATER|after:now',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ];
    }

    public function messages()
    {
        return [
            'type.required' => 'The type field is required.',
            'type.string' => 'The type must be a valid string.',
            'type.in' => 'The type must be one of the following: STUDENT, TEACHER, STAFF.',

            'student_type.nullable' => 'Student type is optional.',

            'send_to.*.required' => 'Each send_to field is required.',
            'send_to.*.array' => 'Each send_to field must be an array.',

            'notice_type.required' => 'The notice type field is required.',
            'notice_type.integer' => 'Notice type must be a valid value.',

            'template_id.nullable' => 'Template ID is optional.',
            'template_id.integer' => 'Template ID must be a valid integer.',
            // 'template_id.exists' => 'The selected template ID must exist in the templates table.', // Uncomment if needed

            'message.required' => 'Message is required.',

            'send_via.required' => 'The send_via field is required.',
            'send_via.array' => 'The send_via field must be an array.',
            'send_via.*.integer' => 'Each send_via value must be an integer.',
            'send_via.*.in' => 'Each send_via value must be one of the following: NOTIFICATION_FOR_APP, ALL, TEXT_MESSAGE, WHATSAPP.',

            'schedule_type.required' => 'The schedule type field is required.',
            'schedule_type.string' => 'The schedule type must be a valid string.',
            'schedule_type.in' => 'The schedule type must be one of the following: NOW, LATER.',

            'schedule_at.date' => 'The schedule_at field must be a valid date.',
            'schedule_at.required_if' => 'The schedule_at field is required if schedule_type is LATER.',
            'schedule_at.after' => 'The schedul date must be equal or greater than now.',

            'image.image' => 'The image must be a valid image file.',
            'image.mimes' => 'The image must be a file of type: jpeg, png, jpg, gif, svg.',
            'image.max' => 'The image size must not exceed 2MB.',
        ];
    }
}
