<?php

namespace App\Services\Pdf;
use App\Models\ExamOrder;
use Barryvdh\DomPDF\Facade\Pdf;

class ExamOrderPdfService
{
    public function generate(ExamOrder $examOrder)
    {
        $groups = collect($examOrder->exams)->groupBy('group');

        return Pdf::loadView('pdf.exam-order', [
            'examOrder' => $examOrder,
            'groups' => $groups
        ]);
    }
}