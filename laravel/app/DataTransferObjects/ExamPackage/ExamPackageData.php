<?php

namespace App\DataTransferObjects\ExamPackage;

class ExamPackageData
{
    /**
     * @param  ExamPackageItemData[]  $items
     */
    public function __construct(
        public readonly string $name,
        public readonly ?string $observations,
        public readonly array $items = [],
    ) {
    }

    public static function fromArray(array $attributes): self
    {
        $items = array_map(
            static fn (array $item): ExamPackageItemData => ExamPackageItemData::fromArray($item),
            $attributes['items'] ?? []
        );

        return new self(
            name: $attributes['name'],
            observations: $attributes['observations'] ?? null,
            items: $items,
        );
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'observations' => $this->observations,
        ];
    }
}

