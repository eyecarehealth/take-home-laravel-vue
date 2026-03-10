<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamPackage extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'exam_id',
        'package_id',
    ];
}
