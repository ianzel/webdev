<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Volunteer extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'contact',
        'role',
        'status',
        // 'photo', // <-- only add this if you created a `photo` column in volunteers table
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Automatically hash password when set
    public function setPasswordAttribute($value): void
    {
        if (!empty($value)) {
            $this->attributes['password'] = Hash::make($value);
        }
    }

    // Relation: volunteer has many tasks
    public function tasks()
    {
        return $this->hasMany(\App\Models\Task::class);
    }

    // Relation: volunteer has many certificates
    public function certificates()
    {
        return $this->hasMany(\App\Models\VolunteerCertificate::class);
    }
}
