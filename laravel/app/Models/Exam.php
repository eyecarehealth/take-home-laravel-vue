<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Exam extends Model
{
    use HasFactory;

    public const GROUPS = [
        'Individual',
        'Grupo 1',
        'Grupo 2',
        'Grupo 3',
        'Grupo 4',
        'Grupo 5',
    ];

    public const LATERALITIES = ['OD', 'OE', 'AO'];

    protected $fillable = [
        'name',
        'laterality',
        'comment',
        'group',
    ];

    /**
     * Items that reference this exam inside packages.
     */
    public function packageItems(): HasMany
    {
        return $this->hasMany(ExamPackageItem::class);
    }

    /**
     * Packages that include this exam.
     */
    public function packages(): BelongsToMany
    {
        return $this->belongsToMany(ExamPackage::class, 'exam_package_items')
            ->withPivot(['id', 'sort_order', 'group', 'laterality', 'comment'])
            ->withTimestamps();
    }

    /**
     * Request items created from this exam.
     */
    public function requestItems(): HasMany
    {
        return $this->hasMany(ExamRequestItem::class);
    }
}

