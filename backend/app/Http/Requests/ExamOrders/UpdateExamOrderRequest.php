<?php

namespace App\Http\Requests\ExamOrders;

use Illuminate\Foundation\Http\FormRequest;

class UpdateExamOrderRequest extends FormRequest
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
            'id' => 'required|exists:exam_request,id',
            'patient_name' => 'required|string|max:255',
            'doctor_name' => 'required|string|max:255',
            'observations' => 'nullable|string',
            'exams.*' => 'exists:exams,id',
            'laterality' => 'nullable|in:OD,OE,AO',
            'group' => 'required|in:Individual,Grupo 1,Grupo 2,Grupo 3,Grupo 4,Grupo 5',
        ];
    }

    public function meessages(): array
    {
        return [
            'required' => 'O campo :attribute é obrigatório.',
            'string' => 'O campo :attribute deve ser uma string.',
            'max' => 'O campo :attribute deve ter no máximo :max caracteres.',
            'laterality.in' => 'O campo laterality deve ser um dos seguintes valores :values.',
            'group.in' => 'O campo group deve ser um dos seguintes valores :values.',
            'exams.*.exists' => 'Um ou mais exames fornecidos não existem.',
            'id.exists' => 'A solicitação de exame com o ID fornecido não existe.',
        ];
    }
}
