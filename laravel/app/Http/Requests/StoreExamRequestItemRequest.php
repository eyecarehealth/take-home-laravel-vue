<?php

namespace App\Http\Requests;

use App\Models\Exam;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreExamRequestItemRequest extends FormRequest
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
            'exam_id' => ['required', 'integer', 'exists:exams,id'],
            'exam_package_id' => ['nullable', 'integer', 'exists:exam_packages,id'],
            'exam_package_item_id' => ['nullable', 'integer', 'exists:exam_package_items,id'],
            'name_snapshot' => ['nullable', 'string'],
            'group' => ['nullable', Rule::in(Exam::GROUPS)],
            'laterality' => ['nullable', Rule::in(Exam::LATERALITIES)],
            'comment' => ['nullable', 'string'],
            'package_name_snapshot' => ['nullable', 'string'],
        ];
    }
}
