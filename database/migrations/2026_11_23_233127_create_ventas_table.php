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
        Schema::create('ventas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('escuela_id')
                ->constrained('escuelas')
                ->cascadeOnDelete();

            $table->string('concepto');

            $table->decimal('monto', 10, 2);

            $table->decimal('costo_instalacion', 10, 2)
                ->default(0);

            $table->decimal('total', 10, 2);

            $table->string('metodo_pago')
                ->nullable();

            $table->date('fecha_pago');

            $table->enum('estatus', [
                'pagado',
                'pendiente',
                'cancelado'
            ])->default('pagado');

            $table->text('observaciones')
                ->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ventas');
    }
};

