<?php

namespace App\Http\Requests;

use App\Models\Exam;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateExamPackageRequest extends FormRequest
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
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'observations' => ['sometimes', 'nullable', 'string'],
            'items' => ['sometimes', 'array'],
            'items.*.exam_id' => ['required_with:items', 'integer', 'exists:exams,id'],
            'items.*.sort_order' => ['nullable', 'integer', 'min:0'],
            'items.*.group' => ['nullable', Rule::in(Exam::GROUPS)],
            'items.*.laterality' => ['nullable', Rule::in(Exam::LATERALITIES)],
            'items.*.comment' => ['nullable', 'string'],
        ];
    }
}
