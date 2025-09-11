<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PackageRequest;
use App\Models\Package;
use App\Models\Exam;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PackageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = $request->get('per_page', 10);
        $paginated = $request->boolean('paginated', true);
        
        // Only load exams for specific requests, not for list view
        $loadExams = $request->boolean('with_exams', false);
        
        $query = Package::select('id', 'name', 'observations')
                       ->orderBy('name');
        
        if ($loadExams) {
            $query->with(['exams' => function($query) {
                $query->select('exams.id', 'exams.name', 'exams.laterality', 'exams.comment', 'exams.group');
            }]);
        }
        
        if ($paginated) {
            $packages = $query->paginate($perPage);
        } else {
            $packages = $query->limit(100)->get(); // Limit to prevent large queries
        }
        
        return response()->json($packages);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(PackageRequest $request): JsonResponse
    {
        \Log::info('Package Store Request', $request->all());
        
        $validatedData = $request->validated();

        $package = Package::create([
            'name' => $validatedData['name'],
            'observations' => $validatedData['observations']
        ]);

        // Extract exam IDs from the exams array
        $examIds = collect($validatedData['exams'])->pluck('id')->toArray();
        $package->exams()->attach($examIds);
        $package->load(['exams' => function($query) {
            $query->select('exams.id', 'exams.name', 'exams.laterality', 'exams.comment', 'exams.group');
        }]);

        \Log::info('Package Created Successfully', ['package' => $package->toArray()]);

        return response()->json($package, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Package $package): JsonResponse
    {
        $package->load(['exams' => function($query) {
            $query->select('exams.id', 'exams.name', 'exams.laterality', 'exams.comment', 'exams.group');
        }]);
        return response()->json($package);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(PackageRequest $request, Package $package): JsonResponse
    {
        \Log::info('Package Update Request', $request->all());
        
        $validatedData = $request->validated();

        $package->update([
            'name' => $validatedData['name'],
            'observations' => $validatedData['observations']
        ]);

        // Extract exam IDs from the exams array  
        $examIds = collect($validatedData['exams'])->pluck('id')->toArray();
        $package->exams()->sync($examIds);
        $package->load(['exams' => function($query) {
            $query->select('exams.id', 'exams.name', 'exams.laterality', 'exams.comment', 'exams.group');
        }]);

        \Log::info('Package Updated Successfully', ['package' => $package->toArray()]);

        return response()->json($package);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Package $package): JsonResponse
    {
        $package->delete();
        return response()->json(null, 204);
    }

    /**
     * Quick list for modals - only essential fields with limited exams
     */
    public function quickList(): JsonResponse
    {
        $packages = Package::select('id', 'name', 'observations')
                          ->orderBy('name')
                          ->limit(20)
                          ->get();
        
        return response()->json($packages);
    }
}
