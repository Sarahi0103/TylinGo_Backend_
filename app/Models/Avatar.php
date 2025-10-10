<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;

class Avatar extends Producto
{
    protected $attributes = ['tipo' => 'avatar'];

    protected static function booted()
    {
        static::addGlobalScope('tipo_avatar', fn (Builder $q) => $q->where('tipo', 'avatar'));
        static::creating(fn ($m) => $m->tipo = 'avatar');
    }
}
