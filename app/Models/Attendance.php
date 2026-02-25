<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = ['employee_id', 'date', 'check_in_time', 'check_out_time', 'delay_minutes', 'attendance_source'];
    protected $casts = ['date' => 'date'];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function delayJustification()
    {
        return $this->hasOne(DelayJustification::class);
    }

    public function calculateDelay()
    {
        $workingHour = WorkingHour::where('effective_date', '<=', $this->date)
            ->orderBy('effective_date', 'desc')
            ->first();

        if (!$workingHour || !$this->check_in_time) {
            return 0;
        }

        $checkIn = Carbon::parse($this->check_in_time);
        $startTime = Carbon::parse($workingHour->start_time);

        return $checkIn->greaterThan($startTime) ? $checkIn->diffInMinutes($startTime) : 0;
    }
}
