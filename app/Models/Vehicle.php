<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    // දත්ත ඇතුළත් කළ හැකි තීරු (Columns) නම් කරන්න
   protected $fillable = [
        'reg_no', 
        'make', 
        'model', 
        'year', 
        'color', 
        'owner_name', 
        'owner_phone'
    ];}