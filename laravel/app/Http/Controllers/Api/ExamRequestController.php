<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\DataTransferObjects\ExamRequest\ExamRequestData;
use App\Http\Requests\StoreExamRequestRequest;
use App\Http\Requests\UpdateExamRequestRequest;
use App\Http\Resources\ExamRequestPrintResource;
use App\Http\Resources\ExamRequestResource;
use App\Models\ExamRequest;
use App\Services\ExamRequest\ExamRequestPrintService;
use App\Services\ExamRequest\ExamRequestService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class ExamRequestController extends Controller
{
    public function __construct(
        private readonly ExamRequestService $examRequestService,
        private readonly ExamRequestPrintService $examRequestPrintService,
    ) {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = (int) $request->integer('per_page', 15);
        $query = $request->string('q')->toString() ?: null;

        $examRequests = $this->examRequestService->paginate($query, $perPage);

        return ExamRequestResource::collection($examRequests);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreExamRequestRequest $request): JsonResponse
    {
        $examRequest = $this->examRequestService->create(
            ExamRequestData::fromArray($request->validated())
        );

        return (new ExamRequestResource($examRequest))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    public function show(ExamRequest $examRequest): ExamRequestResource
    {
        return new ExamRequestResource(
            $examRequest->loadMissing(['items.exam', 'items.examPackage', 'items.examPackageItem'])
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateExamRequestRequest $request, ExamRequest $examRequest): ExamRequestResource
    {
        $examRequest = $this->examRequestService->update(
            $examRequest,
            ExamRequestData::fromArray($request->validated())
        );

        return new ExamRequestResource($examRequest);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ExamRequest $examRequest): Response
    {
        $this->examRequestService->delete($examRequest);

        return response()->noContent();
    }

    public function pdf(ExamRequest $examRequest)
    {
        $printable = $this->examRequestPrintService->buildPrintableData($examRequest);

        $payload = $printable->toArray();

        $pdf = Pdf::loadView('pdf.exam-request', $payload)
            ->setPaper(config('dompdf.default_paper_size', 'a4'), config('dompdf.default_paper_orientation', 'portrait'));

        $fileName = sprintf(
            'solicitacao-%s-%s.pdf',
            Str::slug($payload['request']['patient_name'] ?? 'paciente'),
            now()->format('YmdHis')
        );

        return $pdf->download($fileName);
    }
}
