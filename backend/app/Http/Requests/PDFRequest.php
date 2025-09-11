<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PDFRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return config('api.validation.pdf');
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'selectedExams.array' => 'Os exames selecionados devem ser fornecidos como uma lista.',
            'selectedPackages.array' => 'Os pacotes selecionados devem ser fornecidos como uma lista.',
            'patient_name.string' => 'O nome do paciente deve ser um texto.',
            'doctor_name.string' => 'O nome do médico deve ser um texto.',
            'doctor_crm.string' => 'O CRM do médico deve ser um texto.',
        ];
    }
}
