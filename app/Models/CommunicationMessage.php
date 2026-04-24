<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CommunicationMessage extends Model
{
    use HasFactory;

    protected $table = 'communication_messages';

    protected $fillable = [
        'volunteer_id',
        'from_admin',
        'message',
    ];
}
