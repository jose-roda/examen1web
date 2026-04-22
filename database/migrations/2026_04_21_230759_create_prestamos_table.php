<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('prestamos', function (Blueprint $table) {
        
    $table->id();
    $table->foreignId('cliente_id')->constrained('clientes')->onDelete('cascade');
    $table->foreignId('tipo_prestamo_id')->constrained('tipos_prestamos')->onDelete('restrict');
    $table->decimal('monto',10,2);
    $table->date('fecha_prestamo');
    $table->enum('estado', ['activo', 'pagado', 'vencido'])->default('activo');
    $table->timestamp(created_at);
    $table->timestamps(updated_at);
    
});
    }

    
    public function down(): void
    {
        Schema::dropIfExists('prestamos');
    }
};
