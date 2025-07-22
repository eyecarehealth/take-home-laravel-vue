<?php
// app/Services/ExamPrintContext.php

namespace App\Services;

use App\Services\PrintStrategies\SingleGroupMultiTableStrategy;
use App\Services\PrintStrategies\MultiGroupZipStrategy;
use Illuminate\Support\Facades\Log;

class ExamPrintContext
{
    public function __construct(
        protected SingleGroupMultiTableStrategy $singleGroupStrategy,
        protected MultiGroupZipStrategy $multiGroupStrategy,
    ) {}

    public function print(array $payload): array
    {
        if ($this->allSameGroup($payload)) {
            return $this->singleGroupStrategy->handle($payload);
        }

        return $this->multiGroupStrategy->handle($payload);
    }

    protected function allSameGroup(array $payload): bool
    {
        $groups = collect($payload)
            ->flatMap(fn ($block) => collect($block)
                ->flatMap(fn ($item) => isset($item['exams']) ? $item['exams'] : [$item])
            )
            ->pluck('group')
            ->unique()
            ->values();

        return $groups->count() <= 1;
    }
}
