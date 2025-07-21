<?php

namespace App\Http\Controllers;

use App\Services\ExamPrintService;
use Illuminate\Http\Request;

class ExamPrintController extends Controller
{
    public function __construct(
        protected ExamPrintService $examPrintService
    ) {
        //
    }

    public function __invoke(Request $request)
    {
        
    }
}
