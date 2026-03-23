<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\GeneratePDFRequest;
use App\Services\PDFGeneratorService;
use Illuminate\Http\Response;
use Barryvdh\DomPDF\Facade\Pdf;

class PDFGeneratorController extends Controller
{
    public function __invoke(GeneratePDFRequest $request, PDFGeneratorService $pdfService): Response
    {
        $groupedExams = $pdfService->prepareExamsForPDF($request->validated('exams'));

        $pdf = Pdf::loadView('pdf.solicitation', ['groupedExams' => $groupedExams]);

        return $pdf->download('solicitacao.pdf');
    }
}
