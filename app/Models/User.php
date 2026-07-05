<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;


class User extends Authenticatable
{
 use HasFactory, Notifiable;
 protected $fillable = [
    'name',
    'email',
    'password',
    'role',
    'position',
    'phone', // 👈 මෙන්න මේක අනිවාර්යයෙන්ම ඇතුලට දාලා Save කරන්න
];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    // app/Models/User.php ඇතුළත දාන්න

public function isManager() {
    return $this->role === 'Manager';
}

public function isAssistant() {
    return $this->role === 'Assistant';
}

public function isCashier() {
    return $this->role === 'Cashier';
}

public function isTechnician() {
    return $this->role === 'Technician';
}

public function isCustomer() {
    return $this->role === 'Customer';
}
}
