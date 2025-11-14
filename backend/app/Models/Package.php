<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * @property-read int $id
 * @property-read string $name
 * @property-read string $observations
 * @property-read CarbonInterface $created_at
 * @property-read CarbonInterface $updated_at
 */
final class Package extends Model
{
    public function exams(): BelongsToMany
    {
        return $this
            ->belongsToMany(Exam::class, 'packages_exams')
            ->withPivot(['laterality', 'comment', 'group']);
    }

    /**
     * @return array<string, string>
     */
    public function casts(): array
    {
        return [
            'id' => 'integer',
            'name' => 'string',
            'observations' => 'string',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }
}
