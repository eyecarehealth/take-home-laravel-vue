<?php

namespace App\DataTransferObjects\ExamRequest\Print;

class PrintableGroupData
{
    /**
     * @param  PrintablePackageData[]  $packages
     */
    public function __construct(
        public readonly string $group,
        public readonly int $page,
        public readonly array $packages,
    ) {
    }

    public function toArray(): array
    {
        return [
            'group' => $this->group,
            'page' => $this->page,
            'packages' => array_map(
                static fn (PrintablePackageData $package): array => $package->toArray(),
                $this->packages
            ),
        ];
    }
}

