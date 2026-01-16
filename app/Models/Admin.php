<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use Notifiable;

    // Specify the guard for admin authentication
    protected $guard = 'admin';

    // Mass assignable fields
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    // Hidden fields for serialization
    protected $hidden = [
        'password',
    ];
}
