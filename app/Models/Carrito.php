<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Carrito extends Model
{
    protected $table = 'carritos';
    protected $fillable = ['user_id','estado','moneda'];
    protected $hidden = ['created_at','updated_at'];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'user_id');
    }

    public function items()
    {
        return $this->hasMany(CarritoItem::class, 'carrito_id');
    }

    public function getSubtotalAttribute(): float
    {
        return (float) $this->items->sum(function (CarritoItem $item) {
            $p = $item->producto?->es_oferta
                ? ($item->producto->precio_oferta ?? $item->producto->precio)
                : $item->producto->precio;
            return (float) ($p * $item->cantidad);
        });
    }
}
