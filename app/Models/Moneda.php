<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;

class Moneda extends Producto
{
    protected $attributes = ['tipo' => 'moneda'];

    protected static function booted()
    {
        static::addGlobalScope('tipo_moneda', fn (Builder $q) => $q->where('tipo', 'moneda'));
        static::creating(fn ($m) => $m->tipo = 'moneda');
    }
}
