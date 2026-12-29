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
        Schema::create('licencias', function (Blueprint $table) {
            $table->id();

            $table->foreignId('escuela_id')
                ->constrained('escuelas')
                ->cascadeOnDelete();

            $table->string('codigo')->nullable();

            $table->string('plan');

            $table->integer('limite_alumnos')->default(0);

            $table->date('fecha_inicio');

            $table->date('fecha_vencimiento');

            $table->decimal('precio', 10, 2)->default(0);

            $table->enum('estatus', [
    'disponible',
    'vendida',
    'activa',
    'vencida',
    'cancelada',
    'suspendida'
])->default('disponible');

            $table->text('observaciones')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('licencias');
    }
};
