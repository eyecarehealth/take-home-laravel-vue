<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExamOrders\StoreExamOrderRequest;
use App\Services\ExamOrderService;
use Illuminate\Http\Request;

class ExamOrderController extends Controller
{

    public function store(StoreExamOrderRequest $request, ExamOrderService $examOrderService)
    {
        $validated = $request->validated();
        return response()->json($examOrderService->create($validated), 201);
    }

    public function show(int $id, ExamOrderService $examOrderService)
    {
        return response()->json(
            $examOrderService->show($id)
        );
    }
}
