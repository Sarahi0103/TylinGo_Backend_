<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;

class Skin extends Producto
{
    protected $attributes = ['tipo' => 'skin'];

    protected static function booted()
    {
        static::addGlobalScope('tipo_skin', fn (Builder $q) => $q->where('tipo', 'skin'));
        static::creating(fn ($m) => $m->tipo = 'skin');
    }
}
