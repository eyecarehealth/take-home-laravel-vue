<?php

namespace App\Http\Requests;

use App\Enums\GroupEnum;
use App\Enums\LateralityEnum;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveExamRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'name' => 'required|string|max:255',
            'laterality' => ['nullable', Rule::enum(LateralityEnum::class)],
            'comment' => 'required|string',
            'group' => ['required', Rule::enum(GroupEnum::class)],
        ];

        if ($this->isMethod('put') || $this->isMethod('patch')) {
            $rules['name'] = 'sometimes|required|string|max:255';
            $rules['comment'] = 'sometimes|required|string';
            $rules['group'] = ['sometimes', 'required', Rule::enum(GroupEnum::class)];
        }

        return $rules;
    }
}
