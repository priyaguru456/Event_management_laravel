<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    // Mass assignable fields
    protected $fillable = [
        'title',
        'description',
        'event_date',
        'tickets_available',
    ];

    // Relationships
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
