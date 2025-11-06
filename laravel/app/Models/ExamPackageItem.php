<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExamPackageItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'exam_package_id',
        'exam_id',
        'sort_order',
        'group',
        'laterality',
        'comment',
    ];

    /**
     * Package that owns this configuration.
     */
    public function package(): BelongsTo
    {
        return $this->belongsTo(ExamPackage::class, 'exam_package_id');
    }

    /**
     * Exam referenced by this package item.
     */
    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    /**
     * Request items generated from this package item.
     */
    public function requestItems(): HasMany
    {
        return $this->hasMany(ExamRequestItem::class);
    }
}

