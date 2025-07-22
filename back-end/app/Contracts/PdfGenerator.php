<?php

namespace App\Contracts;

interface PdfGenerator
{
    public function htmlToPdf(string $html): string;
}