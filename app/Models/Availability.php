<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Availability extends Model
{
    use HasFactory;

    protected $fillable = [
        'volunteer_id',
        'date',
        'start_time',
        'end_time',
        'days',       // keep if your DB still has it
        'time_range', // keep if your DB still has it
        'notes',
    ];

    protected $casts = [
        'date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function volunteer()
    {
        return $this->belongsTo(Volunteer::class);
    }

    // If DB has no time_range, this still works in blade as $avail->time_range
    public function getTimeRangeAttribute($value)
    {
        if (!empty($value)) return $value;

        if ($this->start_time && $this->end_time) {
            $s = substr((string)$this->start_time, 0, 5);
            $e = substr((string)$this->end_time, 0, 5);
            return "{$s} - {$e}";
        }

        return '—';
    }
}
