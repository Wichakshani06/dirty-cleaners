<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Customer extends Model
{
    use HasFactory;
    protected $table = 'customers';
    
   protected $fillable = [
    'name', 
    'email', 
    'phone', // 💡 මෙන්න මේ පේළිය අනිවාර්යයෙන්ම තියෙන්න ඕනේ!
];
}
