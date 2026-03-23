<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GeneratePDFRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules()
    {
        return [
            'exams' => 'required|array|min:1',
            'exams.*.name' => 'required|string',
            'exams.*.laterality' => 'nullable|string|in:OD,OE,AO',
            'exams.*.comment' => 'nullable|string',
            'exams.*.group' => 'required|string',
        ];
    }
}
