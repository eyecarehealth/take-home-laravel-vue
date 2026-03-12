<?php

namespace App\Http\Controllers\Exam;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use Illuminate\Http\Request;
use App\Services\Exam\ExamService;
use App\Http\Requests\Exam\StoreExamRequest as StoreExam;
use App\Http\Requests\Exam\UpdateExamRequest as UpdateExam;

class ExamController extends Controller
{
    public function index(Request $request, ExamService $examService)
    {
        $validated = $request->validate([
            'pag' => 'integer|min:1',
        ]);
        return response()->json($examService->all($validated['pag'] ?? 10));
    }

    public function show(Exam $exam)
    {
        return response()->json($exam);
    }

    public function store(StoreExam $request, ExamService $examService)
    {
        $validated = $request->validated();
        return response()->json($examService->create($validated), 201);
    }

    public function update(UpdateExam $request, ExamService $examService, Exam $exam)
    {
        $validated = $request->validated();
        return response()->json($examService->update($exam, $validated));
    }

    public function destroy(ExamService $examService, Exam $exam)
    {
        $examService->delete($exam);
        return response()->json(['Registro excluído'], 204);
    }
}
