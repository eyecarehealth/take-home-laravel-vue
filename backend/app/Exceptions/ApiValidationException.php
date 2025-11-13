<?php

declare(strict_types=1);

namespace App\Exceptions;

use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

final class ApiValidationException extends ValidationException
{
    public function render(): Response
    {
        return jsend($this->validator->getMessageBag()->all(), 'fail', 422);
    }
}
