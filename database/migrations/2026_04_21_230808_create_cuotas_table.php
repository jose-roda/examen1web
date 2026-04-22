<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  
    public function up(): void
    {
        Schema::create('cuotas', function (Blueprint $table) {
            
    $table->id();
    $table->foreignId('prestamo_id')->constrained('prestamos')->onDelete('cascade');
    $table->integer('numero_cuota');
    $table->date('fecha_vencimiento');
    $table->decimal('monto_cuota', 12, 2);
    $table->enum('estado', ['pendiente', 'pagado', 'vencido'])->default('pendiente');
    $table->timestamps();
});
    }

    
    public function down(): void
    {
        Schema::dropIfExists('cuotas');
    }
};
