<?php

namespace App\Services;

use App\Models\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PDFService
{
    public function generateRequestPDF(Request $request)
    {
        $groups = $request->items->groupBy('group');
        $pdf = PDF::loadView('pdf.request', compact('request', 'groups'));
        return $pdf->download("solicitacao-{$request->id}.pdf");
    }
}