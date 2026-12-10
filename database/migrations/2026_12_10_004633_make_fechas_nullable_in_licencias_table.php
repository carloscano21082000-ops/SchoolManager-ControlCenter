<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('licencias', function (Blueprint $table) {
            $table->dateTime('fecha_inicio')
                ->nullable()
                ->change();

            $table->dateTime('fecha_vencimiento')
                ->nullable()
                ->change();
        });
    }

    public function down(): void
    {
        Schema::table('licencias', function (Blueprint $table) {
            $table->dateTime('fecha_inicio')
                ->nullable(false)
                ->change();

            $table->dateTime('fecha_vencimiento')
                ->nullable(false)
                ->change();
        });
    }
};