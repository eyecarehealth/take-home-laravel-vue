<?php

namespace App\Http\Requests\ExamOrders;

use Illuminate\Foundation\Http\FormRequest;

class StoreExamOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'patient_name' => 'required|string|max:255',
            'doctor_name' => 'required|string|max:255',
            'observations' => 'nullable|string',
            'exams.*' => 'exists:exams,id',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'O campo :attribute é obrigatório.',
            'string' => 'O campo :attribute deve ser uma string.',
            'max' => 'O campo :attribute deve ter no máximo :max caracteres.',
            'exams.*.exists' => 'Um ou mais exames fornecidos não existem.',
        ];
    }
}
