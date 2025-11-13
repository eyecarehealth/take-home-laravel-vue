<?php

declare(strict_types=1);

if (! function_exists('jsend')) {
    function jsend(
        $data,
        $status = 'success',
        $statusCode = 200
    ): Symfony\Component\HttpFoundation\Response {
        if ($statusCode === 422) {
            return response()
                ->json([
                    'status' => $status,
                    'message' => 'Validation error.',
                    'errors' => $data,
                ], $statusCode);
        }

        return response()
            ->json([
                'status' => $status,
                'data' => $data,
            ], $statusCode);
    }
}
