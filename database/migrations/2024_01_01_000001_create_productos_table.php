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
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->string('rareza')->nullable(); // comun | raro | epico | legendario
            $table->timestamp('fecha_publicacion')->useCurrent();
            $table->string('etiqueta')->nullable(); // accion | festival | romantico | etc.
            $table->decimal('precio', 10, 2);
            $table->decimal('precio_oferta', 10, 2)->nullable();
            $table->boolean('es_oferta')->default(false);
            $table->string('categoria')->nullable();
            $table->string('videojuego')->nullable();
            $table->string('imagen_path')->nullable();
            $table->string('tipo'); // personaje | moneda | skin | avatar (STI discriminator)
            $table->timestamps();

            $table->index('tipo');
            $table->index('es_oferta');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
