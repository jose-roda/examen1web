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
        Schema::create('tipos_prestamos', function (Blueprint $table) {
    $table->id();
    $table->string('nombre');
    $table->decimal('interes');   
    $table->integer('plazo_meses');
    $table->text('descripcion');
    $table->timestamp(created_at);
    $table->timestamps(updated_at);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tipos_prestamos');
    }
};
