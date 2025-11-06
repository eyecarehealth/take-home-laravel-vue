<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\DataTransferObjects\ExamPackage\ExamPackageData;
use App\Http\Requests\StoreExamPackageRequest;
use App\Http\Requests\UpdateExamPackageRequest;
use App\Http\Resources\ExamPackageResource;
use App\Models\ExamPackage;
use App\Services\ExamPackage\ExamPackageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class ExamPackageController extends Controller
{
    public function __construct(
        private readonly ExamPackageService $examPackageService,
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
            $packages = $this->examPackageService->listAll($query);

            return ExamPackageResource::collection($packages);
        }

        $packages = $this->examPackageService->paginate($query, $perPage);

        return ExamPackageResource::collection($packages);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreExamPackageRequest $request): JsonResponse
    {
        $package = $this->examPackageService->create(
            ExamPackageData::fromArray($request->validated())
        );

        return (new ExamPackageResource($package))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    public function show(ExamPackage $examPackage): ExamPackageResource
    {
        return new ExamPackageResource(
            $examPackage->loadMissing('items.exam')
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateExamPackageRequest $request, ExamPackage $examPackage): ExamPackageResource
    {
        $examPackage = $this->examPackageService->update(
            $examPackage,
            ExamPackageData::fromArray($request->validated())
        );

        return new ExamPackageResource($examPackage);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ExamPackage $examPackage): Response
    {
        $this->examPackageService->delete($examPackage);

        return response()->noContent();
    }
}
