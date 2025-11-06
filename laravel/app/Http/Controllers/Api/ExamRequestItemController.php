<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\DataTransferObjects\ExamRequest\ExamRequestItemData;
use App\Http\Requests\StoreExamRequestItemRequest;
use App\Http\Resources\ExamRequestItemResource;
use App\Models\ExamRequest;
use App\Models\ExamRequestItem;
use App\Services\ExamRequest\ExamRequestService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class ExamRequestItemController extends Controller
{
    public function __construct(
        private readonly ExamRequestService $examRequestService,
    ) {
    }

    public function store(StoreExamRequestItemRequest $request, ExamRequest $examRequest): JsonResponse
    {
        $item = $this->examRequestService->addItem(
            $examRequest,
            ExamRequestItemData::fromArray($request->validated())
        );

        $item->loadMissing(['exam', 'examPackage', 'examPackageItem']);

        return (new ExamRequestItemResource($item))
            ->response()
            ->setStatusCode(201);
    }

    public function destroy(ExamRequest $examRequest, ExamRequestItem $examRequestItem): Response
    {
        abort_if($examRequestItem->exam_request_id !== $examRequest->id, 404);

        $this->examRequestService->removeItem($examRequestItem);

        return response()->noContent();
    }
}
