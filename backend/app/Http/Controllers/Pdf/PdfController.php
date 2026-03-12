<?php

namespace App\Http\Controllers\Pdf;

use App\Http\Controllers\Controller;
use App\Models\ExamOrder;
use App\Services\Pdf\ExamOrderPdfService;
use Illuminate\Http\Request;

class PdfController extends Controller
{
    public function pdf(ExamOrder $examOrder, ExamOrderPdfService $service)
    {
        $pdf = $service->generate($examOrder);

        return $pdf->download('exam-order.pdf');
    }
}
