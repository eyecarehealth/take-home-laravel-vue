<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePackageRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'observations' => ['nullable', 'string'],
            'exam_ids' => ['sometimes', 'array'],
            'exam_ids.*' => ['integer', 'exists:exams,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'O campo nome do pacote é obrigatório.',
            'name.string' => 'O nome do pacote deve ser uma string.',
            'exam_ids.array' => 'Adicione ao menos 1 exame.',
            'exam_ids.*.exists' => 'Algum dos exames informados não existe no banco de dados.',
        ];
    }
}
