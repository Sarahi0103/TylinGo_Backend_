<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

abstract class Producto extends Model
{
    protected $table = 'productos';

    protected $fillable = [
        'nombre',
        'descripcion',
        'rareza',
        'fecha_publicacion',
        'etiqueta',      // accion | festival | romantico | etc.
        'precio',
        'precio_oferta',
        'es_oferta',
        'categoria',
        'videojuego',
        'imagen_path',   // /storage/fotopersonaje.png
        'tipo',          // personaje | moneda | skin | avatar
    ];

    protected $casts = [
        'fecha_publicacion' => 'datetime',
        'precio'            => 'decimal:2',
        'precio_oferta'     => 'decimal:2',
        'es_oferta'         => 'boolean',
    ];

    protected $hidden = ['created_at', 'updated_at'];

    public function getImagenUrlAttribute(): ?string
    {
        return $this->imagen_path ? asset($this->imagen_path) : null;
    }

    public function carritoItems()
    {
        return $this->hasMany(CarritoItem::class, 'producto_id');
    }

    public function scopeEnOferta(Builder $q): Builder
    {
        return $q->where('es_oferta', true);
    }
}
