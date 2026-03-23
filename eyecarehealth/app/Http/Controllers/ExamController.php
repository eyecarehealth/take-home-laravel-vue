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

    public function index(Request $request)
    {
        if ($request->has('page')) {
            return response()->json($this->service->getPaginatedExams(
                $request->input('limit', 10),
                $request->input('search')
            ));
        }
        return response()->json($this->service->getAllExams());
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

    public function destroy(Request $request, int $id)
    {
        $exam = $this->service->findExam($id);
        if (!$exam) {
            return response()->json(['message' => 'Exame não encontrado'], 404);
        }

        $packages = $exam->packages;
        if ($packages->count() > 0 && !$request->boolean('force')) {
            return response()->json([
                'message' => 'Exame vinculado a pacotes',
                'packages' => $packages->pluck('name')
            ], 409);
        }

        $exam->packages()->detach();

        $deleted = $this->service->deleteExam($id);
        if (!$deleted) {
            return response()->json(['message' => 'Erro ao deletar exame'], 400);
        }
        return response()->json(['message' => 'Exame deletado com sucesso']);
    }
}
