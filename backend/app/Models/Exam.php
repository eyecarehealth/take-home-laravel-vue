<?php

namespace App\Models;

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

    protected $casts = [
        'laterality' => 'string',
        'group' => 'string',
    ];

    public function packages(): BelongsToMany
    {
        return $this->belongsToMany(Package::class, 'package_exam');
    }
}
