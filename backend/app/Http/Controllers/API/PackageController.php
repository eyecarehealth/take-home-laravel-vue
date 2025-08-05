<?php

namespace App\Http\Controllers\API;

use App\Models\Package;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePackageRequest;
use App\Http\Resources\PackageResource;

class PackageController extends Controller
{
    public function index()
    {
        return PackageResource::collection(Package::with('exams')->get());
    }

    public function store(StorePackageRequest $request)
    {
        $package = Package::create($request->only('name', 'observations'));
        $package->exams()->sync($request->exams);
        return new PackageResource($package->load('exams'));
    }

    public function show(Package $package)
    {
        return new PackageResource($package->load('exams'));
    }

    public function update(StorePackageRequest $request, Package $package)
    {
        $package->update($request->only('name', 'observations'));
        $package->exams()->sync($request->exams);
        return new PackageResource($package->load('exams'));
    }

    public function destroy(Package $package)
    {
        $package->delete();
        return response()->json(null, 204);
    }
}