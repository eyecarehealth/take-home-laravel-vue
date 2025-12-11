<?php

namespace App\Http\Controllers;

use App\Http\Requests\PackageRequest;
use App\Services\PackageService;
use Barryvdh\DomPDF\Facade\Pdf;

class PackageController extends Controller
{
    public function __construct(private PackageService $service) {}

    /**
     * @OA\Get(
     *     path="/packages",
     *     tags={"Packages"},
     *     summary="Listar pacotes",
     *     @OA\Response(response=200, description="Lista retornada com sucesso")
     * )
     */
    public function getAll()
    {
        return response()->json($this->service->getAll());
    }

    /**
     * @OA\Post(
     *     path="/packages",
     *     tags={"Packages"},
     *     summary="Criar pacote",
     *
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name"},
     *             @OA\Property(property="name", type="string", example="Pacote A"),
     *             @OA\Property(property="observations", type="string", example="Observações do pacote"),
     *             @OA\Property(property="exams", type="array", @OA\Items(type="integer"))
     *         )
     *     ),
     *     @OA\Response(response=201, description="Pacote criado com sucesso")
     * )
     */
    public function create(PackageRequest $request)
    {
        $exam = $this->service->create($request->validated());
        return response()->json($exam, 201);
    }

    /**
     * @OA\Put(
     *     path="/packages/{id}",
     *     tags={"Packages"},
     *     summary="Atualizar pacote",
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID do pacote",
     *         @OA\Schema(type="integer")
     *     ),
     *
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="name", type="string", example="Pacote AB"),
     *             @OA\Property(property="observations", type="string"),
     *             @OA\Property(property="exams", type="array", @OA\Items(type="integer"))
     *         )
     *     ),
     *
     *     @OA\Response(response=200, description="Pacote atualizado com sucesso")
     * )
     */
    public function update(PackageRequest $request, $id)
    {
        $exam = $this->service->update($id, $request->validated());
        return response()->json($exam);
    }

    /**
     * @OA\Delete(
     *     path="/packages/{id}",
     *     tags={"Packages"},
     *     summary="Remover pacote",
     *
     *     @OA\Parameter(
     *         name="id",
     *         description="ID do pacote",
     *         required=true,
     *         in="path",
     *         @OA\Schema(type="integer")
     *     ),
     *
     *     @OA\Response(response=200, description="Pacote removido com sucesso")
     * )
     */
    public function remove($id)
    {
        $this->service->delete($id);
        return response()->json(['message' => 'Deleted successfully']);
    }



}
