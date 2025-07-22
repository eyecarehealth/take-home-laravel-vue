<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreExamRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'laterality' => ['nullable', 'integer', 'in:1,2,3'],
            'comment' => ['required', 'string'],
            'group' => ['required', 'integer', 'in:1,2,3,4,5,6'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'O nome do exame é obrigatório.',
            'laterality.integer' => 'Valor inválido para Lateralidade.',
            'laterality.in' => 'Valor inválido para Lateralidade.',
            'comment.required' => 'O comentário é obrigatório.',
            'group.integer' => 'Valor inválido para Grupo.',
            'group.in' => 'Valor inválido para Grupo.',
        ];
    }
}
