<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'title',
        'desc',
        'location',
        'priority',
        'due',
        'volunteer_id',
        'progress',
        'accepted',
        'proof_file',
        'proof_notes',
        'proof_submitted_at',
    ];

    protected $casts = [
        'accepted' => 'boolean',
        'due' => 'date',
        'proof_submitted_at' => 'datetime',
    ];

    public function volunteer()
    {
        return $this->belongsTo(Volunteer::class);
    }
}
