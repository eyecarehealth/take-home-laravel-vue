<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use Dompdf\Dompdf;
use Dompdf\Options;

final readonly class RequestExamController
{
    public function __invoke(): void
    {
        $data = request()->toArray();

        $groups = [
            [
                'name' => 'Exames Avulsos',
                'observations' => $data['detached']['observations'],
                'exams' => $data['detached']['exams'],
            ],
        ];

        unset($data['detached']);

        foreach ($data as $package) {
            $groups[] = [
                'name' => $package['name'],
                'observations' => $package['observations'],
                'exams' => $package['exams'],
            ];
        }

        $grouped = collect($groups)
            ->flatMap(function ($item) {
                return collect($item['exams'])->map(function ($exam) use ($item) {
                    return [
                        'group' => $exam['group'],
                        'packageName' => $item['name'],
                        'package' => $item,
                        'exam' => $exam,
                    ];
                });
            })
            ->groupBy('group') // 1º agrupamento por group
            ->map(function ($groupItems) {
                return $groupItems->groupBy('packageName'); // 2º agrupamento por package name
            });

        $options = new Options();
        $dompdf = new Dompdf($options);

        $dompdf->loadHtml(view('request-pdf.main', ['groups' => $grouped])->render());
        $dompdf->setPaper('A4');
        $dompdf->render();
        $dompdf->stream('solicitacao_exames.pdf', ['Attachment' => false]);
    }
}
