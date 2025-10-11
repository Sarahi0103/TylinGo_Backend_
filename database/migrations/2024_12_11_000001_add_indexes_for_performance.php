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
        Schema::table('productos', function (Blueprint $table) {
            // Índices para mejorar rendimiento de búsquedas
            // Los básicos ya existen: tipo, es_oferta
            
            $table->index(['videojuego']); // Para búsquedas por juego
            $table->index(['nombre']); // Para búsquedas por nombre
            $table->index(['categoria']); // Para filtros por categoría
            $table->index(['rareza']); // Para filtros por rareza
            $table->index(['fecha_publicacion']); // Para ordenamiento
            
            // Índices compuestos para consultas complejas
            $table->index(['tipo', 'videojuego']); // Tipo + juego (muy común)
            $table->index(['videojuego', 'fecha_publicacion']); // Juego + fecha (para paginación)
            $table->index(['tipo', 'es_oferta']); // Tipo + ofertas
            $table->index(['tipo', 'rareza']); // Tipo + rareza
            
            // Índice para búsquedas de Disney específicamente
            $table->index(['videojuego', 'nombre']); // Para el endpoint Disney optimizado
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('productos', function (Blueprint $table) {
            $table->dropIndex(['videojuego']);
            $table->dropIndex(['nombre']);
            $table->dropIndex(['categoria']);
            $table->dropIndex(['rareza']);
            $table->dropIndex(['fecha_publicacion']);
            $table->dropIndex(['tipo', 'videojuego']);
            $table->dropIndex(['videojuego', 'fecha_publicacion']);
            $table->dropIndex(['tipo', 'es_oferta']);
            $table->dropIndex(['tipo', 'rareza']);
            $table->dropIndex(['videojuego', 'nombre']);
        });
    }
};