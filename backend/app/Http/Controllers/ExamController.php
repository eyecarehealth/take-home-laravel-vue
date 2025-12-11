<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExamRequest;
use App\Services\ExamService;

class ExamController extends Controller
{
    public function __construct(private ExamService $service) {}

    /**
     * @OA\Get(
     *     path="/exams",
     *     tags={"Exams"},
     *     summary="Listar exames",
     *     @OA\Response(response=200, description="Lista de exames retornada")
     * )
     */
    public function getAll()
    {
        return response()->json($this->service->getAll());
    }

    /**
     * @OA\Post(
     *     path="/exams",
     *     tags={"Exams"},
     *     summary="Criar exame",
     *
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name","group","comment"},
     *             @OA\Property(property="name", type="string", example="Exame de Retina"),
     *             @OA\Property(property="laterality", type="string", enum={"OD","OE","AO"}),
     *             @OA\Property(property="comment", type="string", example="Paciente com sinais de irritação"),
     *             @OA\Property(property="group", type="string", example="Grupo 1")
     *         )
     *     ),
     *
     *     @OA\Response(response=201, description="Exame criado com sucesso")
     * )
     */
    public function create(ExamRequest $request)
    {
        $exam = $this->service->create($request->validated());
        return response()->json($exam, 201);
    }

    /**
     * @OA\Put(
     *     path="/exams/{id}",
     *     tags={"Exams"},
     *     summary="Atualizar exame",
     *
     *     @OA\Parameter(
     *         name="id",
     *         description="ID do exame",
     *         required=true,
     *         in="path",
     *         @OA\Schema(type="integer")
     *     ),
     *
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name","group","comment"},
     *             @OA\Property(property="name", type="string", example="Exame Atualizado"),
     *             @OA\Property(property="laterality", type="string", enum={"OD","OE","AO"}),
     *             @OA\Property(property="comment", type="string"),
     *             @OA\Property(property="group", type="string")
     *         )
     *     ),
     *
     *     @OA\Response(response=200, description="Exame atualizado com sucesso")
     * )
     */
    public function update(ExamRequest $request, $id)
    {
        $exam = $this->service->update($id, $request->validated());
        return response()->json($exam);
    }

    /**
     * @OA\Delete(
     *     path="/exams/{id}",
     *     tags={"Exams"},
     *     summary="Remover exame",
     *
     *     @OA\Parameter(
     *         name="id",
     *         description="ID do exame a remover",
     *         required=true,
     *         in="path",
     *         @OA\Schema(type="integer")
     *     ),
     *
     *     @OA\Response(response=200, description="Exame removido com sucesso")
     * )
     */
    public function remove($id)
    {
        $this->service->delete($id);
        return response()->json(['message' => 'Deleted successfully']);
    }
}
