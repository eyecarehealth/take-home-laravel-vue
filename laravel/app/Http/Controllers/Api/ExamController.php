<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\DataTransferObjects\Exam\ExamData;
use App\Http\Requests\StoreExamRequest;
use App\Http\Requests\UpdateExamRequest;
use App\Http\Resources\ExamResource;
use App\Models\Exam;
use App\Services\Exam\ExamService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class ExamController extends Controller
{
    public function __construct(
        private readonly ExamService $examService,
    ) {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = (int) $request->integer('per_page', 15);
        $query = $request->string('q')->toString() ?: null;

        if ($request->boolean('all')) {
            $exams = $this->examService->listAll($query);

            return ExamResource::collection($exams);
        }

        $exams = $this->examService->paginate($query, $perPage);

        return ExamResource::collection($exams);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreExamRequest $request): JsonResponse
    {
        $exam = $this->examService->create(
            ExamData::fromArray($request->validated())
        );

        return (new ExamResource($exam))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Exam $exam): ExamResource
    {
        return new ExamResource($exam);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateExamRequest $request, Exam $exam): ExamResource
    {
        $payload = array_merge(
            $exam->only(['name', 'laterality', 'comment', 'group']),
            $request->validated()
        );

        $exam = $this->examService->update(
            $exam,
            ExamData::fromArray($payload)
        );

        return new ExamResource($exam);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Exam $exam): Response
    {
        $this->examService->delete($exam);

        return response()->noContent();
    }
}
