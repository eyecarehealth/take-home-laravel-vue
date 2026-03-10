<?php

namespace App\Http\Controllers;

use App\Models\ExamOrder;
use App\Services\ExamOrderPdfService;
use Illuminate\Http\Request;

class PdfController extends Controller
{
    public function pdf(ExamOrder $examOrder, ExamOrderPdfService $service)
    {
        $pdf = $service->generate($examOrder);

        return $pdf->download('exam-order.pdf');
    }
}
