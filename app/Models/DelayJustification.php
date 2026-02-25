<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DelayJustification extends Model
{
    use HasFactory;

    protected $fillable = ['attendance_id', 'employee_id', 'description', 'letter_file', 'supporting_document', 'status'];

    public function attendance()
    {
        return $this->belongsTo(Attendance::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
