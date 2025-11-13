<?php

namespace Database\Seeders;


use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Cliente;
use App\Models\Factura;
use App\Models\Pago;
use Illuminate\Support\Str;


class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Cliente::factory()->count(30)->create()->each(function ($cliente) {
            $facturas = Factura::factory()->count(rand(1, 5))->create([
                'cliente_id' => $cliente->id,
                'ci' => $cliente->ci,
            ]);

            $facturas->each(function ($factura) {
                if (rand(0, 1)) { // ~50% pagadas
                    Pago::factory()->create([
                        'factura_id' => $factura->id,
                        'monto_pagado' => $factura->monto,
                        'fecha_pago' => now(),
                    ]);

                    $factura->update([
                        'estado' => 'pagada',
                        'referencia_pago' => strtoupper(Str::random(10)),
                    ]);
                }
            });
        });
    }
}
