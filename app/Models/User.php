<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Properti Fillable: Kolom yang boleh diisi secara massal
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'blood_type',
        'phone',
    ];

    /**
     * Properti Hidden: Kolom yang disembunyikan saat data diubah jadi array/JSON
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casting attributes
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}