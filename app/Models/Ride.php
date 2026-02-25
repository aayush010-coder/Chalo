<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ride extends Model
{
    use HasFactory;

    protected $fillable = [
        'driver_id',
        'first_name',
        'middle_name',
        'last_name',
        'contact_number',
        'email',
        'car_model',
        'car_number_plate',
        'car_color',
        'from',
        'to',
        'pickup_point',
        'pickup_time',
        'travel_date',
        'fare',
        'available_seats',
        'notes',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function driver()
{
    return $this->belongsTo(Driver::class);
}

public function passenger()
{
    return $this->belongsTo(User::class); // ya jo bhi model ho
}

}
