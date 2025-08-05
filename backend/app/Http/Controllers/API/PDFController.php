<?php

namespace App\Http\Controllers\API;

use App\Models\Request;
use App\Services\PDFService;
use Illuminate\Http\Request as HttpRequest;
use App\Http\Controllers\Controller;

class PDFController extends Controller
{
    protected $pdfService;

    public function __construct(PDFService $pdfService)
    {
        $this->pdfService = $pdfService;
    }

    public function generatePDF(Request $request)
    {
        return $this->pdfService->generateRequestPDF($request);
    }
}