<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exame extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'laterality',
        'comment',
        'group'
    ];

    // The relationship with pacotes has been removed as pacotes now store exams as JSON
}
