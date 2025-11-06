<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreExamRequestPackageRequest;
use App\Http\Resources\ExamRequestItemResource;
use App\Models\ExamPackage;
use App\Models\ExamRequest;
use App\Services\ExamRequest\ExamRequestService;
use Illuminate\Http\JsonResponse;

class ExamRequestPackageController extends Controller
{
    public function __construct(
        private readonly ExamRequestService $examRequestService,
    ) {
    }

    public function store(
        StoreExamRequestPackageRequest $request,
        ExamRequest $examRequest,
        ExamPackage $examPackage
    ): JsonResponse {
        $created = $this->examRequestService->addPackage($examRequest, $examPackage);

        $created->each->loadMissing(['exam', 'examPackage', 'examPackageItem']);

        return ExamRequestItemResource::collection($created)
            ->response()
            ->setStatusCode(201);
    }
}
