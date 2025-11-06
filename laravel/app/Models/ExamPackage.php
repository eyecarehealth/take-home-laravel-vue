<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExamPackage extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'observations',
    ];

    /**
     * Items that define which exams compose this package.
     */
    public function items(): HasMany
    {
        return $this->hasMany(ExamPackageItem::class);
    }

    /**
     * Exams included in this package.
     */
    public function exams(): BelongsToMany
    {
        return $this->belongsToMany(Exam::class, 'exam_package_items')
            ->withPivot(['id', 'sort_order', 'group', 'laterality', 'comment'])
            ->withTimestamps();
    }

    /**
     * Request items that were created from this package.
     */
    public function requestItems(): HasMany
    {
        return $this->hasMany(ExamRequestItem::class);
    }
}

