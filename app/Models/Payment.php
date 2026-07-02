<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    // සිස්ටම් එකට දත්ත ඇතුළත් කිරීමට අවසර දෙන Fields (Mass Assignment)
    protected $fillable = [
        'booking_id',
        'payment_method',
        'amount',
        'status',
        'transaction_id'
    ];

    // Booking Model එක සමඟ ඇති සම්බන්ධතාවය (Relationship)
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
    public function payments()
{
    return $this->hasMany(Payment::class);
}
}