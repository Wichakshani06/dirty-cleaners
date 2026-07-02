<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    // දත්ත සුරැකීමට අවසර දෙන තීරු (Columns) මෙහි සඳහන් කළ යුතුය
    protected $fillable = [
        'full_name', 
        'phone_number', 
        'vehicle_number', 
        'booking_date', 
        'booking_time', 
        'additional_notes',
        'service_type'
    ];
}