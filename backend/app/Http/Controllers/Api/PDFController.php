<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PDFRequest;
use App\Models\Exam;
use App\Models\Package;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;

class PDFController extends Controller
{
    public function generateExamReports(PDFRequest $request)
    {
        \Log::info('PDF Generation Request', ['data' => $request->all()]);
        
        $validatedData = $request->validated();

        $selectedExams = $validatedData['selectedExams'] ?? [];
        $selectedPackages = $validatedData['selectedPackages'] ?? [];
        $patientName = $validatedData['patient_name'] ?? 'João Silva';
        $doctorName = $validatedData['doctor_name'] ?? 'Dr. Maria Santos';
        $doctorCRM = $validatedData['doctor_crm'] ?? '12345-SP';
        
        \Log::info('PDF Generation Params', [
            'selectedExams' => $selectedExams,
            'selectedPackages' => $selectedPackages,
            'patient' => $patientName,
            'doctor' => $doctorName
        ]);

        // Organize data by packages and individual exams
        $packagesData = collect();
        $individualExamsData = collect();
        
        // Process individual exams
        if (!empty($selectedExams)) {
            $individualExamsData = collect($selectedExams);
        }
        
        // Process packages with their exams
        if (!empty($selectedPackages)) {
            $packagesData = collect($selectedPackages);
        }
        
        \Log::info('Organized Data', [
            'packages' => $packagesData->count(),
            'individual_exams' => $individualExamsData->count()
        ]);
        
        // Check if we have packages - packages generate separate PDFs
        if ($packagesData->count() > 0) {
            // Multiple PDFs - one for individual exams + one for each package
            return $this->generatePackageBasedPDFs($individualExamsData, $packagesData, $patientName, $doctorName, $doctorCRM);
        } else {
            // Single PDF with all individual exams organized by groups
            return $this->generateSinglePDFWithGroups($individualExamsData, $patientName, $doctorName, $doctorCRM);
        }
    }

    private function generateSinglePDF($examsByGroup, $patientName, $doctorName, $doctorCRM)
    {
        $data = [
            'patient_name' => $patientName,
            'doctor_name' => $doctorName,
            'doctor_crm' => $doctorCRM,
            'date' => now()->format('d/m/Y'),
            'examsByGroup' => $examsByGroup,
            'is_single_pdf' => true
        ];

        \Log::info('Single PDF Data', ['data' => $data]);

        try {
            $pdf = Pdf::loadView('pdf.simple-exam-report', $data);
            $pdf->setPaper('A4', 'portrait');
            
            \Log::info('PDF generated successfully');
            
            return response($pdf->output(), 200)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'inline; filename="solicitacao-exames.pdf"');
        } catch (\Exception $e) {
            \Log::error('PDF Generation Error', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            
            return response()->json([
                'error' => 'Erro ao gerar PDF',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    private function generatePackageBasedPDFs($individualExams, $packages, $patientName, $doctorName, $doctorCRM)
    {
        $pdfs = [];
        
        // First PDF: Individual exams organized by groups (if any)
        if ($individualExams->count() > 0) {
            $groupedExams = $this->organizeExamsByGroups($individualExams);
            
            $data = [
                'patient_name' => $patientName,
                'doctor_name' => $doctorName,
                'doctor_crm' => $doctorCRM,
                'date' => now()->format('d/m/Y'),
                'groups_data' => $groupedExams,
                'is_individual_exams' => true,
                'pdf_title' => 'Exames Avulsos'
            ];

            $pdf = Pdf::loadView('pdf.grouped-exam-report', $data);
            $pdfs[] = [
                'group' => 'Exames-Avulsos',
                'pdf' => base64_encode($pdf->output())
            ];
        }
        
        // One PDF for each package
        foreach ($packages as $package) {
            $packageExams = collect($package['exams'] ?? []);
            $groupedPackageExams = $this->organizeExamsByGroups($packageExams);
            
            $data = [
                'patient_name' => $patientName,
                'doctor_name' => $doctorName,
                'doctor_crm' => $doctorCRM,
                'date' => now()->format('d/m/Y'),
                'groups_data' => $groupedPackageExams,
                'package_info' => $package,
                'is_package' => true,
                'pdf_title' => $package['name'] ?? 'Pacote'
            ];

            $pdf = Pdf::loadView('pdf.grouped-exam-report', $data);
            $pdfs[] = [
                'group' => 'Pacote-' . ($package['name'] ?? $package['id']),
                'pdf' => base64_encode($pdf->output())
            ];
        }

        return response()->json([
            'multiple_pdfs' => true,
            'pdfs' => $pdfs
        ]);
    }
    
    private function generateSinglePDFWithGroups($individualExams, $patientName, $doctorName, $doctorCRM)
    {
        $groupedExams = $this->organizeExamsByGroups($individualExams);
        
        $data = [
            'patient_name' => $patientName,
            'doctor_name' => $doctorName,
            'doctor_crm' => $doctorCRM,
            'date' => now()->format('d/m/Y'),
            'groups_data' => $groupedExams,
            'is_individual_exams' => true,
            'pdf_title' => 'Exames Avulsos'
        ];

        \Log::info('Single PDF with Groups Data', ['data' => $data]);

        try {
            $pdf = Pdf::loadView('pdf.grouped-exam-report', $data);
            $pdf->setPaper('A4', 'portrait');
            
            \Log::info('Single PDF with groups generated successfully');
            
            return response($pdf->output(), 200)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'inline; filename="solicitacao-exames.pdf"');
        } catch (\Exception $e) {
            \Log::error('Single PDF Generation Error', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            
            return response()->json([
                'error' => 'Erro ao gerar PDF',
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
    private function organizeExamsByGroups($exams)
    {
        $groupsData = collect();
        
        // Group exams by their 'group' field
        $examsByGroup = $exams->groupBy('group');
        
        foreach ($examsByGroup as $group => $groupExams) {
            $groupsData->put($group ?: 'Sem Grupo', $groupExams);
        }
        
        return $groupsData;
    }
}
