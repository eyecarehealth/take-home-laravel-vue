<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Exam extends Model
{
    use HasFactory;

    public const LATERALITIES = [
        'OD',
        'OE',
        'AO'
    ];
    public const GROUPS = [
        'individual',
        'grupo 1',
        'grupo 2',
        'grupo 3',
        'grupo 4',
        'grupo 5'
    ];

    protected $fillable = [
        'name',
        'laterality',
        'comment',
    ];

    public function packages(): BelongsToMany
    {
        return $this->belongsToMany(Package::class);
    }
}
