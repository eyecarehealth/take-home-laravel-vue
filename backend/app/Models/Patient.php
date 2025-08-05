<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'birth_date',
        'cpf',
        'gender',
    ];


    protected $table = 'patients';

    public function requests()
    {
        return $this->hasMany(Request::class);
    }

    public function getAgeAttribute()
    {
        return $this->birth_date ? now()->diffInYears($this->birth_date) : null;
    }
    public function getFormattedBirthDateAttribute()
    {
        return $this->birth_date ? $this->birth_date->format('d/m/Y') : null;
    }
    public function getFormattedPhoneAttribute()
    {
        return $this->phone ? preg_replace('/(\d{2})(\d{5})(\d{4})/', '($1) $2-$3', $this->phone) : null;
    }
    public function getFormattedCpfAttribute()
    {
        return $this->cpf ? preg_replace('/(\d{3})(\d{3})(\d{3})(\d{2})/', '$1.$2.$3-$4', $this->cpf) : null;
    }
        
}
