<?php

namespace App\Http\Controllers;

use App\Http\Requests\GenerateFileRequest;
use Barryvdh\DomPDF\Facade\Pdf;

class RequestController extends Controller
{
    /**
     * @OA\Post(
     *     path="/v1/request/generateFile",
     *     tags={"Request"},
     *     summary="Exportar PDF com grupos de pacotes e exames",
     *     @OA\Response(
     *         response=200,
     *         description="PDF exportado com sucesso",
     *         @OA\MediaType(
     *             mediaType="application/pdf"
     *         )
     *     )
     * )
     */
    public function generateFile(GenerateFileRequest $request)
    {
        try {

            $packages = $request->input('packages', []);

            $pdf = PDF::loadView('requests.pdf', [
                'packages' => $packages
            ]);

            return $pdf->download('solicitacao.pdf');
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
                'trace' => $e->getTrace()
            ], 500);
        }
    }
}
