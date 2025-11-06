<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExamRequestItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'exam_request_id',
        'exam_id',
        'exam_package_id',
        'exam_package_item_id',
        'name_snapshot',
        'laterality',
        'comment',
        'group',
        'package_name_snapshot',
    ];

    /**
     * Parent request for this item.
     */
    public function request(): BelongsTo
    {
        return $this->belongsTo(ExamRequest::class, 'exam_request_id');
    }

    /**
     * Exam used to populate the item.
     */
    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    /**
     * Package that originated this request item, if any.
     */
    public function examPackage(): BelongsTo
    {
        return $this->belongsTo(ExamPackage::class);
    }

    /**
     * Package configuration that originated this request item, if any.
     */
    public function examPackageItem(): BelongsTo
    {
        return $this->belongsTo(ExamPackageItem::class);
    }
}

