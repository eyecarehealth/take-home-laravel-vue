<?php
namespace App\Services\PrintStrategies;

use App\Contracts\ExamPrintStrategy;
use App\Contracts\PdfGenerator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class SingleGroupMultiTableStrategy implements ExamPrintStrategy
{
    protected array $meta = [
        'doctor' => 'Dr. Marco Antonio Negreiros',
        'patient' => 'João Vitor Siqueira',
        'cpf' => '419.009.978-35',
    ];

    public function __construct(
        protected PdfGenerator $pdfAdapter,
    ) {
    }

    public function handle(array $payload): array
    {
        $blocks = $this->payloadToBlocks($payload);
        $group = $this->detectGroupFromBlocks($blocks);

        $html = view('pdf.exams_single_group', [
            'group' => $group,
            'blocks' => $blocks,
            'doctor' => $this->meta['doctor'],
            'patient' => $this->meta['patient'],
            'cpf' => $this->meta['cpf'],
            'logo' => public_path('logo.png'),
        ])->render();

        $binary = $this->pdfAdapter->htmlToPdf($html);

        $timestamp = now()->format('YmdHis');
        $filename = "pedido_exames_grupo_{$group}_{$timestamp}.pdf";
        $relPath = "temp_exam_pdfs/{$timestamp}/{$filename}";

        Storage::disk('local')->makeDirectory(dirname($relPath));
        Storage::disk('local')->put($relPath, $binary);

        return [
            'path' => Storage::disk('local')->path($relPath),
            'filename' => $filename,
            'content_type' => 'application/pdf',
        ];
    }

    protected function payloadToBlocks(array $payload): Collection
    {
        $blocks = collect();

        foreach ($payload as $block) {
            $items = collect($block);

            $hasPackages = $items->contains(fn($item) => isset($item['exams']) && is_array($item['exams']));

            if ($hasPackages) {
                $items->each(function ($pkg) use ($blocks) {
                    $exams = collect($pkg['exams'] ?? []);
                    if ($exams->isEmpty()) {
                        return;
                    }
                    $observation = $pkg['observation'] ?? '';

                    $blocks->push([
                        'exams' => $exams->values(),
                        'observation' => $observation,
                    ]);
                });
            } else {
                $exams = $items->values();
                if ($exams->isNotEmpty()) {
                    $observation = $block['observation'] ?? '';
                    $blocks->push([
                        'exams' => $exams,
                        'observation' => $observation,
                    ]);
                }
            }
        }

        return $blocks;
    }

    protected function detectGroupFromBlocks(Collection $blocks): int
    {
        $firstExam = $blocks
            ->map(fn($b) => $b['exams'])
            ->flatten(1)
            ->first();

        return isset($firstExam['group']) ? (int) $firstExam['group'] : 0;
    }
}
