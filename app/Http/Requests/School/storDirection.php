<?php

namespace App\Http\Requests\School;

use Illuminate\Foundation\Http\FormRequest;

class storDirection extends FormRequest
{

    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'school_name' => 'required',
            'address' => 'required',
            'latitude' => 'required',
            'longitude' => 'required',
            'phone' => 'nullable',
            'type' => 'nullable|in:BOOK,UNIFORM'

        ];
    }

}