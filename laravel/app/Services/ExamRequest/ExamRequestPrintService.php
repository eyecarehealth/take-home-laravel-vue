<?php

namespace App\Services\ExamRequest;

use App\DataTransferObjects\ExamRequest\Print\PrintableExamRequestData;
use App\DataTransferObjects\ExamRequest\Print\PrintableGroupData;
use App\DataTransferObjects\ExamRequest\Print\PrintableItemData;
use App\DataTransferObjects\ExamRequest\Print\PrintablePackageData;
use App\Models\Exam;
use App\Models\ExamRequest;

class ExamRequestPrintService
{
    public function buildPrintableData(ExamRequest $examRequest): PrintableExamRequestData
    {
        $examRequest->loadMissing([
            'items.exam',
            'items.examPackage',
            'items.examPackageItem',
        ]);

        $groupOrder = array_flip(Exam::GROUPS);

        $grouped = [];

        foreach ($examRequest->items as $item) {
            $groupName = $item->group ?? Exam::GROUPS[0];
            $packageName = $item->package_name_snapshot
                ?? $item->examPackage?->name
                ?? 'Exames avulsos';

            $grouped[$groupName][$packageName][] = $item;
        }

        // sort groups by predefined order
        uksort($grouped, static function (string $left, string $right) use ($groupOrder): int {
            $leftOrder = $groupOrder[$left] ?? PHP_INT_MAX;
            $rightOrder = $groupOrder[$right] ?? PHP_INT_MAX;

            return $leftOrder <=> $rightOrder;
        });

        $page = 1;
        $groups = [];

        foreach ($grouped as $groupName => $packages) {
            $packageData = [];

            ksort($packages);

            foreach ($packages as $packageName => $items) {
                usort($items, static function ($a, $b) {
                    $aOrder = $a->examPackageItem->sort_order ?? PHP_INT_MAX;
                    $bOrder = $b->examPackageItem->sort_order ?? PHP_INT_MAX;

                    if ($aOrder === $bOrder) {
                        return $a->id <=> $b->id;
                    }

                    return $aOrder <=> $bOrder;
                });

                $printableItems = array_map(
                    static fn ($item): PrintableItemData => new PrintableItemData(
                        id: $item->id,
                        name: $item->name_snapshot,
                        laterality: $item->laterality,
                        comment: $item->comment,
                        packageName: $packageName,
                    ),
                    $items
                );

                $packageData[] = new PrintablePackageData(
                    name: $packageName,
                    items: $printableItems,
                );
            }

            $groups[] = new PrintableGroupData(
                group: $groupName,
                page: $page,
                packages: $packageData,
            );

            $page++;
        }

        return new PrintableExamRequestData($examRequest, $groups);
    }
}

