<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $fillable = ['name', 'observations'];

    public function exams()
    {
        return $this->belongsToMany(Exam::class, 'package_exam');
    }

    public function requests()
    {
        return $this->hasMany(Request::class);
    }
}
