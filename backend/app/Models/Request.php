<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Request extends Model
{
    use HasFactory;

    protected $fillable = ['patient_id', 'doctor_id', 'request_date'];

    protected $table = 'requests';

    public function items(): HasMany
    {
        return $this->hasMany(RequestItem::class);
    }
}