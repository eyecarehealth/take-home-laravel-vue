<?php

namespace App\Http\Controllers\API;

use App\Models\Exam;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreExamRequest;
use App\Http\Resources\ExamResource;

class ExamController extends Controller
{
    public function index()
    {
        return ExamResource::collection(Exam::all());
    }

    public function store(StoreExamRequest $request)
    {
        $exam = Exam::create($request->validated());
        return new ExamResource($exam);
    }

    public function show(Exam $exam)
    {
        return new ExamResource($exam);
    }

    public function update(StoreExamRequest $request, Exam $exam)
    {
        $exam->update($request->validated());
        return new ExamResource($exam);
    }

    public function destroy(Exam $exam)
    {
        $exam->delete();
        return response()->json(null, 204);
    }
}