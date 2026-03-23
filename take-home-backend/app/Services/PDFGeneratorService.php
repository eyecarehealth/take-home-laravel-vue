<?php

namespace App\Services;

use App\Models\Exam;
use App\Models\Package;
use Illuminate\Support\Collection;

class PDFGeneratorService
{
    public function prepareExamsForPDF(array $exams)
    {
        return collect($exams)->map(function ($exam) {
            return (object) $exam;
        })->groupBy('group');
    }
}
