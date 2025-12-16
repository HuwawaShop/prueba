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
        Schema::create('InformacionUsuarios', function (Blueprint $table) {
            $table->id();

            $table->foreignId('id_usuario')
            ->constrained('Usuarios', 'id')
            ->cascadeOnDelete();
            
            $table->char('genero', 1);
            $table->index('genero');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('informacion_usuarios');
    }
};
