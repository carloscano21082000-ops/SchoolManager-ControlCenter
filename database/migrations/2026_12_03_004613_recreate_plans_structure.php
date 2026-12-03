<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('plans', function (Blueprint $table) {

            $table->foreignId('sistema_id')
                ->nullable()
                ->constrained('sistemas')
                ->nullOnDelete();

            $table->string('nombre')->nullable();

            $table->string('tipo')->nullable();

            $table->integer('limite')->default(0);

            $table->decimal('precio_1_mes', 10, 2)->default(0);

            $table->decimal('precio_3_meses', 10, 2)->default(0);

            $table->decimal('precio_6_meses', 10, 2)->default(0);

            $table->decimal('precio_12_meses', 10, 2)->default(0);

            $table->boolean('activo')->default(true);
        });
    }

    public function down(): void
    {
        Schema::table('plans', function (Blueprint $table) {

            $table->dropConstrainedForeignId('sistema_id');

            $table->dropColumn([
                'nombre',
                'tipo',
                'limite',
                'precio_1_mes',
                'precio_3_meses',
                'precio_6_meses',
                'precio_12_meses',
                'activo',
            ]);
        });
    }
};
