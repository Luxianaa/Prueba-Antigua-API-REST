<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    /** @use HasFactory<\Database\Factories\ClienteFactory> */
    use HasFactory;
    
    

    protected $fillable = [
        'ci',
        'nombre',
        'primer_apellido',
        'segundo_apellido'
    ];

    public function facturas()
    {
        return $this->hasMany(Factura::class);
    }
}
