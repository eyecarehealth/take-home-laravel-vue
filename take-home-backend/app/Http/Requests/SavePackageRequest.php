<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SavePackageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'name' => 'required|string|max:255',
            'observations' => 'nullable|string',
            'exams' => 'required|array|min:1',
            'exams.*' => 'required|integer|exists:exams,id',
        ];

        if ($this->isMethod('put') || $this->isMethod('patch')) {
            $rules['name'] = 'sometimes|required|string|max:255';
            $rules['exams'] = 'sometimes|required|array|min:1';
        }

        return $rules;
    }
}
