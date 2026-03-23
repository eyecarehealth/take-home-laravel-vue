<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SavePackageRequest;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PackageController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->query('per_page', 10);
        return response()->json(Package::with('exams')->paginate($perPage));
    }

    public function store(SavePackageRequest $request)
    {
        $validated = $request->validated();

        $package = DB::transaction(function () use ($validated) {
            $package = Package::create([
                'name' => $validated['name'],
                'observations' => $validated['observations'] ?? null,
            ]);

            $package->exams()->sync($validated['exams']);

            return $package;
        });

        $package->load('exams');

        return response()->json($package, 201);
    }

    public function update(SavePackageRequest $request, Package $package)
    {
        $validated = $request->validated();

        $package = DB::transaction(function () use ($validated, $package) {
            $package->update([
                'name' => $validated['name'] ?? $package->name,
                'observations' => array_key_exists('observations', $validated) ? $validated['observations'] : $package->observations,
            ]);

            if (isset($validated['exams'])) $package->exams()->sync($validated['exams']);

            return $package;
        });

        $package->load('exams');

        return response()->json($package);
    }

    public function destroy(Package $package)
    {
        $package->delete();
        return response()->json(null, 204);
    }
}
