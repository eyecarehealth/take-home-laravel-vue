<?php

namespace App\Http\Controllers;

use App\Services\ExamPrintContext;
use Illuminate\Http\Request;

class PrintExamsController extends Controller
{

    public function __construct(
        private ExamPrintContext $context
    ) {
    }

    public function __invoke(Request $request)
    {
        $payload = $request->all();

        $result = $this->context->print($payload);

        return response()->download(
            $result['path'],
            $result['filename'],
            ['Content-Type' => $result['content_type']]
        )->deleteFileAfterSend(true);
    }
}
