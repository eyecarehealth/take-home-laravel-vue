<?php

namespace App\Http\Controllers\Package;

use App\Http\Controllers\Controller;
use App\Http\Requests\ExamPackage\StorePackageRequest;
use App\Models\Package;
use App\Services\Package\PackageService;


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

    public function index()
    {
        $packages = Package::with('exams')->get();

        return response()->json(['data' => $packages], 200);
    }
}
