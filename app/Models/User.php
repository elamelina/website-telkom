<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    // 1. Menentukan nama tabel tunggal sesuai dengan phpMyAdmin Anda
    protected $table = 'users'; 

    // 2. Mengubah primary key bawaan Laravel dari 'id' menjadi 'username'
    protected $primaryKey = 'username';
    
    // 3. Informasikan bahwa primary key bukan integer auto-increment melainkan string
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'username',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}