<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Service\PackageService;
use App\Http\Requests\StorePackageRequest;

class PackageController extends Controller
{
    protected $service;

    public function __construct(PackageService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $query = $request->get('search');
        $perPage = $request->get('limit', 10);
        return response()->json($this->service->getPackages($perPage, $query));
    }

    public function store(StorePackageRequest $request)
    {
        $package = $this->service->createPackage($request->validated());
        $package->load('exams');
        return response()->json($package, 201);
    }

    public function show($id)
    {
        $package = $this->service->findPackage($id);
        if (!$package) {
            return response()->json(['message' => 'Pacote não encontrado'], 404);
        }
        return response()->json($package);
    }

    public function update(StorePackageRequest $request, $id)
    {
        if (!$this->service->updatePackage($id, $request->validated())) {
            return response()->json(['message' => 'Erro ao atualizar ou pacote não encontrado'], 400);
        }
        return response()->json(['message' => 'Pacote atualizado com sucesso']);
    }

    public function destroy($id)
    {
        $package = $this->service->findPackage($id);

        if (!$package) {
            return response()->json(['message' => 'Pacote não encontrado'], 404);
        }

        $this->service->deletePackage($id);

        return response()->json(['message' => 'Pacote deletado com sucesso']);
    }
    
}
