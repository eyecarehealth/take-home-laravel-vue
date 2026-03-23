<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreExamRequest;
use App\Service\ExamService;

class ExamController extends Controller
{
    protected $service;
    
    public function __construct(ExamService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $exams = $this->service->getAllExams();
        return response()->json($exams);
    }
    
    public function getGroups()
    {
        $groups = $this->service->getExamGroups();
        return response()->json($groups);
    }

    public function store(StoreExamRequest $request)
    {
        $exam = $this->service->createExam($request->validated());
        return response()->json($exam, 201);
    }

    public function show(int $id)  
    {
        $exam = $this->service->findExam($id);
        if (!$exam) {
            return response()->json(['message' => 'Exame não encontrado'], 404);
        }
        return response()->json($exam);
    }

    public function update(Request $request, int $id)
    {
        $updated = $this->service->updateExam($id, $request->all());
        if (!$updated) {
            return response()->json(['message' => 'Erro ao atualizar ou exame não encontrado'], 400);
        }
        return response()->json(['message' => 'Exame atualizado com sucesso']);
    }

    public function destroy(int $id)
    {
        $deleted = $this->service->deleteExam($id);
        if (!$deleted) {
            return response()->json(['message' => 'Erro ao deletar ou exame não encontrado'],  400);
        }
        return response()->json(['message' => 'Exame deletado com sucesso']);
    }
}
