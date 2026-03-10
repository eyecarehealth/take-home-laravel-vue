<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamOrder extends Model
{
    
    protected $fillable = [
        'patient_name',
        'doctor_name',
        'observations',
    ];

    public function exams()
    {
        return $this->belongsToMany(Exam::class, 'exam_orders_exams');
    }
}
