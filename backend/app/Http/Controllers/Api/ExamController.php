<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Actions\Exam\DestroyPackage;
use App\Actions\Exam\StorePackage;
use App\Http\FormRequests\Api\SaveExamFormRequest;
use App\Http\Resources\ExamResource;
use App\Repositories\ExamRepository;
use Symfony\Component\HttpFoundation\Response;

final readonly class ExamController
{
    public function index(ExamRepository $repository): Response
    {
        $items = $repository->all();

        return jsend(['exams' => ExamResource::collection($items)]);
    }

    public function store(
        SaveExamFormRequest $request,
        ExamRepository $repository,
        StorePackage $action
    ): Response {
        $item = $action->handle($repository, $request->validated());

        return jsend(
            ['exam' => new ExamResource($item)],
            'success',
            201
        );
    }

    public function destroy(
        ExamRepository $repository,
        DestroyPackage $action,
        int            $id
    ): Response {
        $action->handle($repository, $id);

        return jsend([], 'success', 202);
    }
}
