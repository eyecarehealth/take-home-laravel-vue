<?php

namespace App\Models;

use App\Enums\GroupEnum;
use App\Enums\LateralityEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Exam extends Model
{
    protected $fillable = [
        'name',
        'laterality',
        'comment',
        'group',
    ];

    protected function casts(): array
    {
        return [
            'laterality' => LateralityEnum::class,
            'group' => GroupEnum::class
        ];
    }

    public function packages(): BelongsToMany
    {
        return $this->belongsToMany(Package::class);
    }
}
