<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JustificationSession extends Model
{
    use HasFactory;

    protected $fillable = ['start_date', 'end_date', 'status'];
    protected $casts = ['start_date' => 'date', 'end_date' => 'date'];

    public function isOpen()
    {
        return $this->status === 'open';
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'open');
    }
}
