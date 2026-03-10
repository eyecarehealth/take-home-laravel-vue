<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExamPackage\StorePackageRequest;
use App\Models\Package;
use App\Services\PackageService;


class PackageController extends Controller
{
    public function store(StorePackageRequest $request, PackageService $PackageService)
    {
        $validatedData = $request->validated();

        $examPackage = $PackageService->create($validatedData);

        return response()->json($examPackage, 201);
    }
    public function show(Package $package)
    {
        return response()->json($package->with('exams')->find($package->id));
    }
    public function destroy(PackageService $packageService, Package $package)
    {
        $packageService->delete($package);

        return response()->json(['Pacote deletado.'], 204);
    }
}
