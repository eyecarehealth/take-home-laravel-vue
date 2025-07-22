<?php

namespace App\Adapters;

use App\Contracts\PdfGenerator;
use Dompdf\Dompdf;
use Dompdf\Options;

class DomPdfAdapter implements PdfGenerator
{
    protected Dompdf $dompdf;

    public function __construct(?Options $options = null)
    {

    }

    public function htmlToPdf(string $html): string
    {
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->render();
        return $dompdf->output();
    }
}