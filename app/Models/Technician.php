<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Technician extends Model
{
    use HasFactory;

    // 👈 ප්‍රධාන ප්‍රයිමරි කී එක ID එකක් නෙමෙයි නම් මේක අනිවාර්යයි
    protected $primaryKey = 'technician_id'; 

    // 👈 ඩේටාබේස් එකට ඇතුලත් කරන්න අවසර දෙන කොලම් ටික මෙන්න මේ විදිහට දාන්න
    protected $fillable = [
        'name',
        'contact',
        'email',
        'specialization',
        'status',
        'profile_photo'
    ];
}