<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Pago extends Model
{
    /** @use HasFactory<\Database\Factories\PagoFactory> */
    use HasFactory;

    protected $table = 'pagos';
    protected $fillable = [
        'factura_id',
        'monto_pagado',
        'fecha_pago'
    ];
    public function factura()
    {
        return $this->belongsTo(Factura::class, 'factura_id');
    }
}
