<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ExamRequest extends FormRequest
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
        $rules = config('api.validation.exam');
        
        // For update requests, make some fields optional
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $rules['name'] = 'sometimes|required|string|max:255';
            $rules['group'] = 'sometimes|required|in:Individual,Grupo 1,Grupo 2,Grupo 3,Grupo 4,Grupo 5';
        }
        
        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'O nome do exame é obrigatório.',
            'name.max' => 'O nome do exame não pode ter mais de 255 caracteres.',
            'laterality.in' => 'A lateralidade deve ser OD, OE ou AO.',
            'group.required' => 'O grupo do exame é obrigatório.',
            'group.in' => 'O grupo deve ser Individual, Grupo 1, Grupo 2, Grupo 3, Grupo 4 ou Grupo 5.',
        ];
    }
}
