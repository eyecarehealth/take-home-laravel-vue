<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Actions\Exam\CreateExam;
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
        CreateExam $action
    ): Response {
        $item = $action->handle($repository, $request->validated());

        return jsend(
            ['exam' => new ExamResource($item)],
            'success',
            201
        );
    }
}
