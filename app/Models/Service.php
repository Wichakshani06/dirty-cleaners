<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    // දත්ත ගබඩාවට එකතු කළ හැකි තීරුවල නම් (Mass Assignment)
    protected $fillable = [
        'name',
        'category',
        'price',
        'status',
    ];
}