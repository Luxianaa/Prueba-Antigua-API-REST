<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Factura extends Model
{
    /** @use HasFactory<\Database\Factories\FacturaFactory> */
    use HasFactory;

    protected $table = 'facturas';
    protected $fillable = [
        'monto',
        'estado',
        'fecha_emision',
        'fecha_vencimiento',
    ];

        public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }
    public function pagos()
    {
        return $this->hasMany(Pago::class);
    }

}
