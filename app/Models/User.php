<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

protected $fillable = [
    'name',
    'username',
    'email',
    'alamat',
    'password',
    'role',
];


    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Relasi: User punya banyak Payment
    public function payments()
    {
        return $this->hasMany(Payment::class, 'user_id');
    }

    // Cek role
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isWarga()
    {
        return $this->role === 'warga';
    }
}
