<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;

class Admin extends Usuario
{
    protected $attributes = ['role' => 'admin'];

    protected static function booted()
    {
        static::addGlobalScope('solo_admins', fn (Builder $q) => $q->where('role', 'admin'));
        static::creating(fn ($m) => $m->role = 'admin');
    }
}
