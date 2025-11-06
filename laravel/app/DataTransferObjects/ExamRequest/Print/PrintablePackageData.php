<?php

namespace App\DataTransferObjects\ExamRequest\Print;

class PrintablePackageData
{
    /**
     * @param  PrintableItemData[]  $items
     */
    public function __construct(
        public readonly string $name,
        public readonly array $items,
    ) {
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'items' => array_map(
                static fn (PrintableItemData $item): array => $item->toArray(),
                $this->items
            ),
        ];
    }
}

