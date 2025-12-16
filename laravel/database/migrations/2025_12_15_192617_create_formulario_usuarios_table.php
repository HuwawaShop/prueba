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
        Schema::create('FormularioUsuarios', function (Blueprint $table) {
            $table->id();
            $table->string('nif', 9);
            $table->dateTime('fecha_registro')->useCurrent();
            $table->index(['nif', 'fecha_registro']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('formulario_usuarios');
    }
};