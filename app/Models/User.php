<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;


class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'auth_provider',
        'google_id',
        'email',
        'password',
        'nama_profil',
        'username',
        'lokasi_utama',
        'avatar_url',
        'tema',
        'bahasa',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}
