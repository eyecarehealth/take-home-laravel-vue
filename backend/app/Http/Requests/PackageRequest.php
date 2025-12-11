<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PackageRequest extends FormRequest
{
    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'observations' => 'nullable|string',
            'exams' => 'array',
            'exams.*' => 'integer|exists:exams,id'
        ];
    }
}
