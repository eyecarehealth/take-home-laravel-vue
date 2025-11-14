<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Component\HttpFoundation\Response;

final readonly class RequestExamController
{
    public function __invoke(): Response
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

        $name = 'solicitacao_exames_'.uniqid().'.pdf';
        file_put_contents(storage_path('app/public/request-exams/'.$name), $dompdf->output());

        return jsend(['url' => url('storage/request-exams/'.$name)], 'success', 201);
    }
}
