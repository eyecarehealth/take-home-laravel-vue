<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Exame;

class ExamesController extends Controller
{
    public function selectAll() {
        return response()->json(Exame::all());
    }

    public function criarNovoExame(Request $request) {
        $data = $request->validate([
            'name' => 'required|string',
            'laterality' => 'nullable|in:Olho Direito,Olho Esquerdo,Ambos os Olhos',
            'comment' => 'required|string',
            'group' => 'required|in:Individual,Grupo 1,Grupo 2,Grupo 3,Grupo 4,Grupo 5',
        ]);
        return response()->json(Exame::create($data), 201);
    }
}
