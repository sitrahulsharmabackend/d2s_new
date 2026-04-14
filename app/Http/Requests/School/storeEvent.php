<?php 
namespace App\Http\Requests\School;

use Illuminate\Foundation\Http\FormRequest;

class storeEvent extends FormRequest
{
    public function rules()
    {
        return [
            'type' => 'required|in:holiday,event',
            'title' => 'required|string',
            'from_date' => 'required|date',
            'to_date' => 'nullable|date|after_or_equal:from_date',
            'description' => 'nullable|string'
        ];
    }
}