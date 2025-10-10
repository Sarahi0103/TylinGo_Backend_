<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';

    protected $fillable = ['name','email','password','role'];
    protected $hidden = ['password','remember_token','created_at','updated_at'];
    protected $casts  = ['email_verified_at' => 'datetime'];

    public function carritos()
    {
        return $this->hasMany(Carrito::class, 'user_id');
    }

    public function esAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
