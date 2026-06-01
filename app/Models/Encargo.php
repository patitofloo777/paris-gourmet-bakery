<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Encargo extends Model
{
    use HasFactory;

    protected $fillable = [
        'cliente_id',
        'nombre_cliente_casual',
        'producto',
        'cantidad',
        'cupon_descuento',
        'descripcion_detallada',
        'telefono_contacto',
        'fecha_entrega',
        'total',
        'anticipo',
        'estado'
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }
}