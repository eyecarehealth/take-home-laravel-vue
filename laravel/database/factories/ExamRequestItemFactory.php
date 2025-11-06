<?php

namespace Database\Factories;

use App\Models\Exam;
use App\Models\ExamPackage;
use App\Models\ExamPackageItem;
use App\Models\ExamRequest;
use App\Models\ExamRequestItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ExamRequestItem>
 */
class ExamRequestItemFactory extends Factory
{
    protected $model = ExamRequestItem::class;

    public function definition(): array
    {
        return [
            'exam_request_id' => ExamRequest::factory(),
            'exam_id' => Exam::factory(),
            'exam_package_id' => null,
            'exam_package_item_id' => null,
            'name_snapshot' => null,
            'laterality' => $this->faker->optional()->randomElement(Exam::LATERALITIES),
            'comment' => $this->faker->optional()->paragraph(),
            'group' => $this->faker->randomElement(Exam::GROUPS),
            'package_name_snapshot' => null,
        ];
    }

    public function fromPackage(ExamPackage $package = null, ExamPackageItem $packageItem = null): static
    {
        return $this->state(function (array $attributes) use ($package, $packageItem) {
            $package ??= ExamPackage::factory()->create();
            $packageItem ??= ExamPackageItem::factory()->for($package)->create();

            return [
                'exam_id' => $packageItem->exam_id,
                'exam_package_id' => $package->id,
                'exam_package_item_id' => $packageItem->id,
                'group' => $packageItem->group ?? $packageItem->exam?->group,
                'laterality' => $packageItem->laterality ?? $packageItem->exam?->laterality,
                'package_name_snapshot' => $package->name,
            ];
        });
    }

    public function configure(): static
    {
        return $this->afterMaking(function (ExamRequestItem $item) {
            if ($item->exam) {
                $item->name_snapshot ??= $item->exam->name;
                $item->group ??= $item->exam->group;
                $item->laterality ??= $item->exam->laterality;
            }

            if ($item->examPackageItem) {
                $item->examPackage ??= $item->examPackageItem->package;
            }

            if ($item->examPackage) {
                $item->package_name_snapshot ??= $item->examPackage->name;
            }
        })->afterCreating(function (ExamRequestItem $item) {
            if ($item->exam && !$item->name_snapshot) {
                $item->forceFill(['name_snapshot' => $item->exam->name])->save();
            }

            if ($item->examPackage && !$item->package_name_snapshot) {
                $item->forceFill(['package_name_snapshot' => $item->examPackage->name])->save();
            }
        });
    }
}

