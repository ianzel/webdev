<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = [
        'volunteer_id',
        'from_admin',
        'message',
    ];

    public function volunteer()
    {
        return $this->belongsTo(Volunteer::class);
    }
}
