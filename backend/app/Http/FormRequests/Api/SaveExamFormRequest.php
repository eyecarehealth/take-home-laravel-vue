<?php

declare(strict_types=1);

namespace App\Http\FormRequests\Api;

final class SaveExamFormRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
        ];
    }
}
