<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'ride_id',
        'passenger_id',
        'seats_booked',
    ];

    // Relationship to the User model (passenger)
    public function passenger()
    {
        return $this->belongsTo(User::class, 'passenger_id');
    }

    // Relationship to the Ride model
    public function user()
{
    return $this->belongsTo(User::class, 'passenger_id');
}

public function driver()
{
    return $this->belongsTo(Driver::class, 'driver_id');
}

public function ride()
{
    return $this->belongsTo(Ride::class, 'ride_id');
}
}