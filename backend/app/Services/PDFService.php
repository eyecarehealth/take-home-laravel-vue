<?php

namespace App\Services;

use App\Services\ExamGroupingService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Collection;

class PDFService
{
    public function __construct(
        private ExamGroupingService $examGroupingService
    ) {}

    public function generateExamReports(array $requestData): array
    {
        $groupedExams = $this->examGroupingService->groupExamsByPackageAndGroup($requestData);
        
        $pdfs = [];
        
        foreach ($groupedExams as $group => $packages) {
            $pdf = $this->generateGroupPDF($packages, $group);
            $pdfs[] = [
                'group' => $group,
                'pdf' => $pdf,
                'filename' => "exames_{$group}.pdf"
            ];
        }
        
        return $pdfs;
    }

    private function generateGroupPDF(Collection $packages, string $group): string
    {
        $patientData = $this->getMockPatientData();
        $doctorData = $this->getMockDoctorData();
        
        $html = view('pdf.exam-report', [
            'packages' => $packages,
            'group' => $group,
            'patient' => $patientData,
            'doctor' => $doctorData,
            'date' => now()->format('d/m/Y')
        ])->render();
        
        $pdf = PDF::loadHTML($html);
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->output();
    }

    private function getMockPatientData(): array
    {
        return [
            'name' => 'João Silva',
            'age' => 35,
            'gender' => 'Masculino',
            'document' => '123.456.789-00'
        ];
    }

    private function getMockDoctorData(): array
    {
        return [
            'name' => 'Dr. Maria Santos',
            'crm' => 'CRM/SP 123456',
            'specialty' => 'Oftalmologia'
        ];
    }
}