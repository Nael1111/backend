<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkingHour extends Model
{
    use HasFactory;

    protected $fillable = ['start_time', 'end_time', 'effective_date'];
    protected $casts = ['effective_date' => 'date'];
}
