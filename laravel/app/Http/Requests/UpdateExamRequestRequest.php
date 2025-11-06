<?php

namespace App\Http\Requests;

use App\Models\Exam;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateExamRequestRequest extends FormRequest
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
            'patient_name' => ['sometimes', 'required', 'string', 'max:255'],
            'patient_document' => ['sometimes', 'nullable', 'string', 'max:255'],
            'doctor_name' => ['sometimes', 'required', 'string', 'max:255'],
            'doctor_document' => ['sometimes', 'nullable', 'string', 'max:255'],
            'requested_at' => ['sometimes', 'nullable', 'date'],
            'observations' => ['sometimes', 'nullable', 'string'],
            'items' => ['sometimes', 'array'],
            'items.*.exam_id' => ['required_with:items', 'integer', 'exists:exams,id'],
            'items.*.exam_package_id' => ['nullable', 'integer', 'exists:exam_packages,id'],
            'items.*.exam_package_item_id' => ['nullable', 'integer', 'exists:exam_package_items,id'],
            'items.*.name_snapshot' => ['nullable', 'string'],
            'items.*.group' => ['nullable', Rule::in(Exam::GROUPS)],
            'items.*.laterality' => ['nullable', Rule::in(Exam::LATERALITIES)],
            'items.*.comment' => ['nullable', 'string'],
            'items.*.package_name_snapshot' => ['nullable', 'string'],
        ];
    }
}
