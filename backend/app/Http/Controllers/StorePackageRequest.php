<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePackageRequest extends FormRequest
{
    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'observations' => 'nullable|string',
            'exams' => 'required|array',
            'exams.*' => 'exists:exams,id',
        ];
    }
}