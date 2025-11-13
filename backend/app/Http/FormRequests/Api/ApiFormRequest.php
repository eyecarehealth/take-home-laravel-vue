<?php

namespace App\Http\FormRequests\Api;

use App\Exceptions\ApiValidationException;
use Illuminate\Foundation\Http\FormRequest;

abstract class ApiFormRequest extends FormRequest
{
    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        throw new ApiValidationException($validator);
    }
}
