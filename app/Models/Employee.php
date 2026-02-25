<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'matricule', 'status'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function delayJustifications()
    {
        return $this->hasMany(DelayJustification::class);
    }

    public function fingerprints()
    {
        return $this->hasMany(Fingerprint::class);
    }
}
