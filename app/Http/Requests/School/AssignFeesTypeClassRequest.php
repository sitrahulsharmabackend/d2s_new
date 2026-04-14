<?php
namespace App\Http\Requests\School;

use Illuminate\Foundation\Http\FormRequest;

class AssignFeesTypeClassRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules = [
            'assign_class' =>  'required|array|min:1',
            // 'type_of_fees_type' => 'required',
        ];

        $id = request()->route('id') ?? null;
        if (!$id) {
            $rules['fees_type'] = 'required|array|min:1';
        } else {
            $rules['fees_type'] = 'nullable|array';
        }

        return $rules;
    }

    public function messages()
    {
        return [];
    }
}
