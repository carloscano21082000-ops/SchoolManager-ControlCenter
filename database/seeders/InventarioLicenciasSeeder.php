<?php

namespace Database\Seeders;

use App\Models\Licencia;
use App\Models\Sistema;
use Illuminate\Database\Seeder;

class InventarioLicenciasSeeder extends Seeder
{
    public function run(): void
    {
        $school = Sistema::where(
            'codigo',
            'SCHOOLMANAGER'
        )->first();

        $comercial = Sistema::where(
            'codigo',
            'CMCOMERCIAL'
        )->first();

        if (!$school || !$comercial) {
            return;
        }

        /*
        |--------------------------------------------------------------------------
        | SCHOOLMANAGER
        |--------------------------------------------------------------------------
        */

        for ($i = 1; $i <= 10; $i++) {

            Licencia::firstOrCreate([
                'codigo' =>
                    'SM-12M-' .
                    strtoupper(substr(md5(uniqid('', true)), 0, 10))
            ], [
                'escuela_id' => null,
                'sistema_id' => $school->id,
                'plan' => 'Empresarial',
                'duracion_meses' => 12,
                'limite_alumnos' => 500,
                'cantidad_dispositivos' => null,
                'precio' => 5900,
                'estatus' => Licencia::DISPONIBLE,
                'observaciones' => 'Inventario automático',
            ]);
        }

        for ($i = 1; $i <= 15; $i++) {

            Licencia::firstOrCreate([
                'codigo' =>
                    'SM-06M-' .
                    strtoupper(substr(md5(uniqid('', true)), 0, 10))
            ], [
                'escuela_id' => null,
                'sistema_id' => $school->id,
                'plan' => 'Profesional',
                'duracion_meses' => 6,
                'limite_alumnos' => 300,
                'cantidad_dispositivos' => null,
                'precio' => 2300,
                'estatus' => Licencia::DISPONIBLE,
                'observaciones' => 'Inventario automático',
            ]);
        }

        for ($i = 1; $i <= 20; $i++) {

            Licencia::firstOrCreate([
                'codigo' =>
                    'SM-03M-' .
                    strtoupper(substr(md5(uniqid('', true)), 0, 10))
            ], [
                'escuela_id' => null,
                'sistema_id' => $school->id,
                'plan' => 'Básico',
                'duracion_meses' => 3,
                'limite_alumnos' => 100,
                'cantidad_dispositivos' => null,
                'precio' => 700,
                'estatus' => Licencia::DISPONIBLE,
                'observaciones' => 'Inventario automático',
            ]);
        }

        for ($i = 1; $i <= 55; $i++) {

            Licencia::firstOrCreate([
                'codigo' =>
                    'SM-01M-' .
                    strtoupper(substr(md5(uniqid('', true)), 0, 10))
            ], [
                'escuela_id' => null,
                'sistema_id' => $school->id,
                'plan' => 'Básico',
                'duracion_meses' => 1,
                'limite_alumnos' => 100,
                'cantidad_dispositivos' => null,
                'precio' => 250,
                'estatus' => Licencia::DISPONIBLE,
                'observaciones' => 'Inventario automático',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | C&M COMERCIAL
        |--------------------------------------------------------------------------
        */

        for ($i = 1; $i <= 10; $i++) {

            Licencia::firstOrCreate([
                'codigo' =>
                    'CMC-12M-' .
                    strtoupper(substr(md5(uniqid('', true)), 0, 10))
            ], [
                'escuela_id' => null,
                'sistema_id' => $comercial->id,
                'plan' => '1 Laptop',
                'duracion_meses' => 12,
                'cantidad_dispositivos' => 1,
                'limite_alumnos' => null,
                'precio' => 2760,
                'estatus' => Licencia::DISPONIBLE,
                'observaciones' => 'Inventario automático',
            ]);
        }

        for ($i = 1; $i <= 15; $i++) {

            Licencia::firstOrCreate([
                'codigo' =>
                    'CMC-06M-' .
                    strtoupper(substr(md5(uniqid('', true)), 0, 10))
            ], [
                'escuela_id' => null,
                'sistema_id' => $comercial->id,
                'plan' => '2 Laptops',
                'duracion_meses' => 6,
                'cantidad_dispositivos' => 2,
                'limite_alumnos' => null,
                'precio' => 2430,
                'estatus' => Licencia::DISPONIBLE,
                'observaciones' => 'Inventario automático',
            ]);
        }

        for ($i = 1; $i <= 20; $i++) {

            Licencia::firstOrCreate([
                'codigo' =>
                    'CMC-03M-' .
                    strtoupper(substr(md5(uniqid('', true)), 0, 10))
            ], [
                'escuela_id' => null,
                'sistema_id' => $comercial->id,
                'plan' => '3 Laptops',
                'duracion_meses' => 3,
                'cantidad_dispositivos' => 3,
                'limite_alumnos' => null,
                'precio' => 1794,
                'estatus' => Licencia::DISPONIBLE,
                'observaciones' => 'Inventario automático',
            ]);
        }

        for ($i = 1; $i <= 55; $i++) {

            Licencia::firstOrCreate([
                'codigo' =>
                    'CMC-01M-' .
                    strtoupper(substr(md5(uniqid('', true)), 0, 10))
            ], [
                'escuela_id' => null,
                'sistema_id' => $comercial->id,
                'plan' => '1 Laptop',
                'duracion_meses' => 1,
                'cantidad_dispositivos' => 1,
                'limite_alumnos' => null,
                'precio' => 250,
                'estatus' => Licencia::DISPONIBLE,
                'observaciones' => 'Inventario automático',
            ]);
        }
    }
}