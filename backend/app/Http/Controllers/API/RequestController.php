<?php

namespace App\Http\Controllers\API;

use App\Models\Request;
use App\Models\RequestItem;
use App\Services\RequestService;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRequestRequest;
use App\Http\Resources\RequestResource;

class RequestController extends Controller
{
    protected $requestService;

    public function __construct(RequestService $requestService)
    {
        $this->requestService = $requestService;
    }

    public function index()
    {
        return RequestResource::collection(Request::with('items.exam', 'items.package')->get());
    }

    public function store(StoreRequestRequest $request): JsonResponse
    {
        $requestData = $request->validated();
        $solicitacao = $this->requestService->createRequest($requestData);
        return response()->json(new RequestResource($solicitacao), 201);
    }

    public function show(Request $request)
    {
        return new RequestResource($request->load('items.exam', 'items.package'));
    }
}