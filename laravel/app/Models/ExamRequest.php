<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExamRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_name',
        'patient_document',
        'doctor_name',
        'doctor_document',
        'requested_at',
        'observations',
    ];

    protected $casts = [
        'requested_at' => 'datetime',
    ];

    /**
     * Items associated with this request.
     */
    public function items(): HasMany
    {
        return $this->hasMany(ExamRequestItem::class);
    }
}

