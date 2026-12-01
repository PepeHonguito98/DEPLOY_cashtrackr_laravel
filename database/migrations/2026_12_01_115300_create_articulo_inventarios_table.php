
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('articulos_inventario', function (Blueprint $table) {
            $table->id();

            // Identificación
            $table->string('marca', 100);
            $table->string('modelo', 150);
            $table->string('codigo', 100)->nullable();
            $table->text('descripcion')->nullable();

            // Precios
            $table->decimal('precio_venta', 12, 2)->default(0);

            // Existencias
            $table->unsignedInteger('stock')->default(0);
            $table->unsignedInteger('stock_minimo')->default(0);
            $table->unsignedInteger('en_camino')->default(0);

            // Estado
            $table->boolean('activo')->default(true);

            $table->timestamps();

            // Índices
            $table->index(['marca', 'modelo']);
            $table->index('codigo');
            $table->index('activo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('articulos_inventario');
    }
};
