<?php

namespace App\Http\Requests\School;

use App\Enums\RecipientType;
use App\Enums\SendMode;
use App\Enums\SendTiming;
use App\Enums\SendVia;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateNotificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;  // admin guard / policy laga sakte ho
    }

    public function rules(): array
    {
        return [
            'recipient_type' => ['required', Rule::in(array_column(RecipientType::cases(), 'value'))],
            'send_via' => ['required', Rule::in(array_column(SendVia::cases(), 'value'))],
            'mode' => ['required', Rule::in(array_column(SendMode::cases(), 'value'))],
            'title' => ['required', 'string', 'max:255'],
            'message_by' => ['required'],
            'message' => ['required_if:message_by,WITHOUT_TEMPLATE', 'string'],
            'template_id' => ['required_if:message_by,TEMPLATE'],
            // 'timing' => ['required', Rule::in(array_column(SendTiming::cases(), 'value'))],
            // 'schedule_at' => ['nullable', 'date', 'after:now'],
            'filters' => ['nullable', 'array'],
        ];
    }

    protected function prepareForValidation()
    {
        // Agar message_by TEMPLATE hai aur template_id select hai
        if ($this->input('message_by') === 'TEMPLATE' && $this->filled('template_id')) {
            // Example: fetch template HTML from DB or wherever
            // Yaha assume aapke templates Model ka use ho raha hai
            $template = \App\Models\NotificationTemplate::find($this->input('template_id'));

            if ($template) {
                // Set 'message' field in request
                $this->merge([
                    'message' => $template->message  // ya $template->html
                ]);
            }
        }
    }

    public function messages(): array
    {
        return [
            'recipient_type.required' => 'Send For is required.',
            'recipient_type.in' => 'Selected Send For is invalid.',
            'send_via.required' => 'Send via field is required.',
            'send_via.in' => 'Selected send via option is invalid.',
            'mode.required' => 'Type is required.',
            'mode.in' => 'Selected Type is invalid.',
            'title.required' => 'Title is required.',
            'title.string' => 'Title must be a string.',
            'title.max' => 'Title may not be greater than 255 characters.',
            'message_by.required' => 'Please select how you want to send the message.',
            // Conditional messages
            'message.required_if' => 'Message is required',
            'message.string' => 'Message must be a valid string.',
            'template_id.required_if' => 'Template is required',
            'filters.array' => 'Filters must be an array.',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $type = $this->input('recipient_type');
            $filters = $this->input('filters', []);

            /* -------- Timing -------- */
            if (
                $this->timing === SendTiming::LATER->value &&
                empty($this->schedule_at)
            ) {
                $validator->errors()->add(
                    'schedule_at',
                    'Schedule time is required when timing is later.'
                );
            }

            /* -------- Recipient Type Rules -------- */
            match ($type) {
                RecipientType::STUDENT->value =>
                    empty($filters['student_class_ids']) &&
                    $validator->errors()->add(
                        'filters.student_class_ids',
                        'Please select Class.'
                    ),
                RecipientType::STUDENT->value =>
                    empty($filters['student_ids']) &&
                    $validator->errors()->add(
                        'filters.student_ids',
                        'Please select at least one student.'
                    ),

                RecipientType::CLASS_WISE->value =>
                    empty($filters['class_ids']) &&
                    $validator->errors()->add(
                        'filters.class_ids',
                        'Please select class.'
                    ),

                RecipientType::STAFF->value =>
                    empty($filters['staff_ids']) &&
                    $validator->errors()->add(
                        'filters.staff_ids',
                        'Please select staff.'
                    ),

                /* -------- ALL CASES (no filters needed) -------- */
                RecipientType::ALL_STUDENTS->value,
                RecipientType::STAFF->value =>
                    null,

                default => null
            };
        });
    }
}
