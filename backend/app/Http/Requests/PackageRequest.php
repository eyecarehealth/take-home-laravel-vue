<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PackageRequest extends FormRequest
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
        $rules = config('api.validation.package');
        
        // For update requests, make some fields optional
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $rules['name'] = 'sometimes|required|string|max:255';
            $rules['exams'] = 'sometimes|required|array';
        }
        
        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'O nome do pacote é obrigatório.',
            'name.max' => 'O nome do pacote não pode ter mais de 255 caracteres.',
            'exams.required' => 'É necessário selecionar pelo menos um exame.',
            'exams.array' => 'Os exames devem ser fornecidos como uma lista.',
            'exams.*.id.required' => 'O ID do exame é obrigatório.',
            'exams.*.id.exists' => 'O exame selecionado não existe.',
            'exams.*.name.required' => 'O nome do exame é obrigatório.',
        ];
    }
}
