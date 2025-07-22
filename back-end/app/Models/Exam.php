<?php

namespace App\Models;

use App\Enums\GroupEnum;
use App\Enums\LateralityEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Exam extends Model
{
    use HasFactory;

    protected $casts = [
        'laterality' => LateralityEnum::class,
        'group' => GroupEnum::class,
    ];

    protected $fillable = [
        'name',
        'laterality',
        'comment',
        'group',
    ];

    protected $appends = [
        'laterality_label',
        'group_label'
    ];

    public function packages(): BelongsToMany
    {
        return $this->belongsToMany(Package::class);
    }

    public function getLateralityLabelAttribute(): ?string
    {
        return $this->laterality?->label();
    }

    public function getGroupLabelAttribute(): ?string
    {
        return $this->group?->label();
    }
}
