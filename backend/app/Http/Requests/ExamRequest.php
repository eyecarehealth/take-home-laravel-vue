<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ExamRequest extends FormRequest
{
    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'laterality' => 'nullable|in:OD,OE,AO',
            'comment' => 'required|string',
            'group' => 'required|in:Individual,Grupo 1,Grupo 2,Grupo 3,Grupo 4,Grupo 5'
        ];
    }
}
