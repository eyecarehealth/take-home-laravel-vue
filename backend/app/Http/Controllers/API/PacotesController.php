<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Pacote;

class PacotesController extends Controller
{

    public function criarPacote() {
        $data = request()->validate([
            'name' => 'required|string',
            'observations' => 'nullable|string',
            'exams' => 'required|array',
            'exams.*.name' => 'required|string',
        ]);
        return response()->json(Pacote::create($data), 201);
    }

    public function listarPacotes() {
        return response()->json(Pacote::all());
    }
}
