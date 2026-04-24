<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VolunteerCertificate extends Model
{
    use HasFactory;

    protected $table = 'volunteer_certificates';

    protected $fillable = [
        'volunteer_id',
        'certificate_no',
        'title',
        'completed_tasks',
        'hours_total',
        'issued_at',
    ];

    protected $casts = [
        'issued_at' => 'datetime',
    ];

    public function volunteer()
    {
        return $this->belongsTo(Volunteer::class);
    }
}
