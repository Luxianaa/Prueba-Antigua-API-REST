<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('facturas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')
                    ->constrained('clientes')
                    ->onDelete('cascade');
            $table->decimal('monto', 10, 2);
            $table->enum('estado', ['pendiente', 'pagada', 'vencida'])->default('pendiente');
            $table->date('fecha_emision');
            $table->date('fecha_vencimiento');
            $table->timestamps();
            // $table->string('empresa');
            // $table->string('estado')->default('pendiente');
            // $table->string('ci')->nullable();
            // $table->string('referencia_pago')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('facturas');
    }
};
