<?php

declare(strict_types=1);

namespace App\Http\FormRequests\Api;

use Illuminate\Validation\Rules\In;

final class SavePackageFormRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'observations' => ['string', 'nullable'],
            'exams' => ['required', 'array', 'min:1'],
            'exams.*.exam_id' => ['required', 'numeric', 'exists:exams,id'],
            'exams.*.laterality' => ['required', 'nullable', new In(['OD', 'OE', 'AO'])],
            'exams.*.comment' => ['required'],
        ];
    }
}
