<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'specialization',
        'license_number',
        'birth_date',
    ];

    protected $table = 'doctors';

    public function requests()
    {
        return $this->hasMany(Request::class);
    }

    public function getFormattedPhoneAttribute()
    {
        return $this->phone ? preg_replace('/(\d{2})(\d{5})(\d{4})/', '($1) $2-$3', $this->phone) : null;
    }

    public function getFormattedLicenseNumberAttribute()
    {
        return $this->license_number ? preg_replace('/(\d{2})(\d{4})(\d{4})/', '$1.$2.$3', $this->license_number) : null;
    }
    public function getAgeAttribute()
    {
        return $this->birth_date ? now()->diffInYears($this->birth_date) : null;
    }
    public function getFormattedBirthDateAttribute()
    {
        return $this->birth_date ? $this->birth_date->format('d/m/Y') : null;
    }
    public function getFormattedEmailAttribute()
    {
        return $this->email ? strtolower($this->email) : null;
    }
}