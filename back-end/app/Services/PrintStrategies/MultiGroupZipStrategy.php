<?php

namespace App\Services\PrintStrategies;

use App\Contracts\ExamPrintStrategy;
use App\Contracts\PdfGenerator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class MultiGroupZipStrategy implements ExamPrintStrategy
{
    protected array $meta = [
        'doctor' => 'Dr. Marco Antonio Negreiros',
        'patient' => 'João Vitor Siqueira',
        'cpf' => '419.009.978-35',
    ];

    public function __construct(
        protected PdfGenerator $pdfAdapter
    ) {
    }

    public function handle(array $payload): array
    {
        $groups = $this->groupExams($payload);

        $timestamp = now()->format('YmdHis');
        $tempDir = "temp_exam_pdfs/{$timestamp}";
        Storage::disk('local')->makeDirectory($tempDir);

        $pdfPaths = [];
        foreach ($groups as $group => $exams) {
            $pdfPaths[] = $this->generatePdfForGroup((int) $group, $exams, $tempDir);
        }

        $zipRel = "{$tempDir}/pedido_exames_{$timestamp}.zip";
        $zipAbs = Storage::disk('local')->path($zipRel);

        $zip = new ZipArchive();
        if ($zip->open($zipAbs, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException("Falha ao criar ZIP em {$zipAbs}");
        }

        foreach ($pdfPaths as $abs) {
            $zip->addFile($abs, basename($abs));
        }
        $zip->close();

        return [
            'path' => $zipAbs,
            'filename' => basename($zipRel),
            'content_type' => 'application/zip',
        ];
    }

    protected function groupExams(array $payload): Collection
    {
        return collect($payload)
            ->flatMap(function ($block) {
                return collect($block)->flatMap(function ($item) {
                    return (isset($item['exams']) && is_array($item['exams']))
                        ? $item['exams']
                        : [$item];
                });
            })
            ->map(function ($exam) {
                $group = $exam['group'] ?? 0;
                $exam['group'] = is_numeric($group) ? (int) $group : 0;
                return $exam;
            })
            ->groupBy('group')
            ->sortKeys();
    }

    protected function generatePdfForGroup(int $group, Collection $exams, string $tempDir): string
    {
        $html = view('pdf.exams', [
            'title' => 'Solicitação de Exames',
            'group' => $group,
            'exams' => $exams,
            'doctor' => $this->meta['doctor'],
            'patient' => $this->meta['patient'],
            'cpf' => $this->meta['cpf'],
            'logo' => public_path('logo.png'),
        ])->render();

        $binary = $this->pdfAdapter->htmlToPdf($html);

        file_put_contents(storage_path("logs/pdf_raw_group_{$group}.pdf"), $binary);

        $fileName = "grupo_{$group}.pdf";
        $relPath = "{$tempDir}/{$fileName}";

        Storage::disk('local')->put($relPath, $binary);

        return Storage::disk('local')->path($relPath);
    }
}
