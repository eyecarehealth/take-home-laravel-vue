<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ExamRequest;
use App\Models\Exam;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ExamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = $request->get('per_page', 20);
        $paginated = $request->boolean('paginated', true);
        
        if ($paginated) {
            $exams = Exam::select('id', 'name', 'laterality', 'comment', 'group')
                        ->orderBy('name')
                        ->paginate($perPage);
            return response()->json($exams);
        } else {
            $exams = Exam::select('id', 'name', 'laterality', 'comment', 'group')
                        ->orderBy('name')
                        ->limit(100)
                        ->get();
            return response()->json($exams);
        }
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(ExamRequest $request): JsonResponse
    {
        $exam = Exam::create($request->validated());
        return response()->json($exam, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Exam $exam): JsonResponse
    {
        return response()->json($exam);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(ExamRequest $request, Exam $exam): JsonResponse
    {
        $exam->update($request->validated());
        return response()->json($exam);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Exam $exam): JsonResponse
    {
        $exam->delete();
        return response()->json(null, 204);
    }

    /**
     * Quick list for modals - only essential fields
     */
    public function quickList(): JsonResponse
    {
        $exams = Exam::select('id', 'name')
                    ->orderBy('name')
                    ->limit(50)
                    ->get();
        
        return response()->json($exams);
    }
}
