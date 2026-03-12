<?php

namespace App\Http\Controllers\Exam;

use App\Http\Controllers\Controller;
use App\Http\Requests\ExamOrders\StoreExamOrderRequest;
use App\Services\Exam\ExamOrderService;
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

    public function index(Request $request, ExamOrderService $examOrderService)
    {
        $validated = $request->validate([
            'pag' => 'integer|min:1',
        ]);
        return response()->json($examOrderService->all($validated['pag'] ?? 10));
    }
}
