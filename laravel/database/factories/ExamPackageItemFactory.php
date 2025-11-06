<?php

namespace Database\Factories;

use App\Models\Exam;
use App\Models\ExamPackage;
use App\Models\ExamPackageItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ExamPackageItem>
 */
class ExamPackageItemFactory extends Factory
{
    protected $model = ExamPackageItem::class;

    public function definition(): array
    {
        return [
            'exam_package_id' => ExamPackage::factory(),
            'exam_id' => Exam::factory(),
            'sort_order' => $this->faker->numberBetween(0, 20),
            'group' => $this->faker->optional()->randomElement(Exam::GROUPS),
            'laterality' => $this->faker->optional()->randomElement(Exam::LATERALITIES),
            'comment' => $this->faker->optional()->sentence(6),
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (ExamPackageItem $item) {
            if ($item->exam) {
                $item->group ??= $item->exam->group;
                $item->laterality ??= $item->exam->laterality;
                $item->comment ??= $item->exam->comment;
            }
        });
    }
}
