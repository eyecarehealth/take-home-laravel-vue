<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GenerateFileRequest extends FormRequest
{
    public function rules()
    {
        return [
            'packages' => ['required', 'array'],

            'packages.*.name' => ['required', 'string'],
            'packages.*.group' => ['required', 'string'],

            'packages.*.exams' => ['required', 'array'],

            'packages.*.exams.*.name' => ['required', 'string'],
            'packages.*.exams.*.laterality' => ['required', 'string'],
            'packages.*.exams.*.comment' => ['nullable', 'string'],
        ];
    }
}
