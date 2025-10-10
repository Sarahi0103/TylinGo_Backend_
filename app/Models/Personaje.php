<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;

class Personaje extends Producto
{
    protected $attributes = ['tipo' => 'personaje'];

    protected static function booted()
    {
        static::addGlobalScope('tipo_personaje', fn (Builder $q) => $q->where('tipo', 'personaje'));
        static::creating(fn ($m) => $m->tipo = 'personaje');
    }
}
