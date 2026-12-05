<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Sistema;
use App\Models\Plan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@schoolmanager.com'],
            [
                'name' => 'Admin Render',
                'password' => Hash::make('12345678'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'cnaranjocano@gmail.com'],
            [
                'name' => 'Carlos Cano',
                'password' => Hash::make('12345678'),
            ]
        );

        $school = Sistema::create([
            'nombre' => 'SchoolManager',
            'codigo' => 'SCHOOLMANAGER',
            'descripcion' => 'Sistema de control escolar',
            'tipo_licencia' => 'alumnos',
            'activo' => true,
        ]);

        $comercial = Sistema::create([
            'nombre' => 'C&M Comercial',
            'codigo' => 'CMCOMERCIAL',
            'descripcion' => 'Sistema de ventas e inventarios',
            'tipo_licencia' => 'equipos',
            'activo' => true,
        ]);

        // SchoolManager
        Plan::create([
            'sistema_id' => $school->id,
            'nombre' => 'Básico',
            'tipo' => 'alumnos',
            'limite' => 100,
            'precio_1_mes' => 250,
            'precio_3_meses' => 700,
            'precio_6_meses' => 1300,
            'precio_12_meses' => 2400,
            'activo' => true,
        ]);

        Plan::create([
            'sistema_id' => $school->id,
            'nombre' => 'Profesional',
            'tipo' => 'alumnos',
            'limite' => 300,
            'precio_1_mes' => 450,
            'precio_3_meses' => 1250,
            'precio_6_meses' => 2300,
            'precio_12_meses' => 4200,
            'activo' => true,
        ]);

        Plan::create([
            'sistema_id' => $school->id,
            'nombre' => 'Empresarial',
            'tipo' => 'alumnos',
            'limite' => 500,
            'precio_1_mes' => 650,
            'precio_3_meses' => 1850,
            'precio_6_meses' => 3400,
            'precio_12_meses' => 5900,
            'activo' => true,
        ]);

        Plan::create([
            'sistema_id' => $school->id,
            'nombre' => 'Ilimitado',
            'tipo' => 'alumnos',
            'limite' => 999999,
            'precio_1_mes' => 1000,
            'precio_3_meses' => 2800,
            'precio_6_meses' => 5200,
            'precio_12_meses' => 9600,
            'activo' => true,
        ]);

        // C&M Comercial
        Plan::create([
            'sistema_id' => $comercial->id,
            'nombre' => '1 Laptop',
            'tipo' => 'equipos',
            'limite' => 1,
            'precio_1_mes' => 250,
            'precio_3_meses' => 690,
            'precio_6_meses' => 1350,
            'precio_12_meses' => 2760,
            'activo' => true,
        ]);

        Plan::create([
            'sistema_id' => $comercial->id,
            'nombre' => '2 Laptops',
            'tipo' => 'equipos',
            'limite' => 2,
            'precio_1_mes' => 450,
            'precio_3_meses' => 1242,
            'precio_6_meses' => 2430,
            'precio_12_meses' => 4968,
            'activo' => true,
        ]);

        Plan::create([
            'sistema_id' => $comercial->id,
            'nombre' => '3 Laptops',
            'tipo' => 'equipos',
            'limite' => 3,
            'precio_1_mes' => 650,
            'precio_3_meses' => 1794,
            'precio_6_meses' => 3510,
            'precio_12_meses' => 7176,
            'activo' => true,
        ]);

        Plan::create([
            'sistema_id' => $comercial->id,
            'nombre' => '5 Laptops',
            'tipo' => 'equipos',
            'limite' => 5,
            'precio_1_mes' => 950,
            'precio_3_meses' => 2622,
            'precio_6_meses' => 5130,
            'precio_12_meses' => 10488,
            'activo' => true,
        ]);

        Plan::create([
            'sistema_id' => $comercial->id,
            'nombre' => 'Corporativo',
            'tipo' => 'equipos',
            'limite' => 999999,
            'precio_1_mes' => 1500,
            'precio_3_meses' => 4140,
            'precio_6_meses' => 8100,
            'precio_12_meses' => 16560,
            'activo' => true,
        ]);

        // Escuela Demo

        $escuelaDemo = \App\Models\Escuela::updateOrCreate(
            [
                'nombre' => 'Escuela Demo',
            ],
            [
                'director' => 'Administrador',
                'telefono' => '9930000000',
                'correo' => 'demo@escuela.com',
                'ciudad' => 'Comalcalco',
                'estado' => 'Tabasco',
                'direccion' => 'Escuela de demostración',
                'estatus' => 'activa',
            ]
        );

        // Licencia Demo

        \App\Models\Licencia::updateOrCreate(
            [
                'codigo' => 'DEMO-SM-2027',
            ],
            [
                'escuela_id' => $escuelaDemo->id,
                'sistema_id' => $school->id,
                'plan' => 'Empresarial',
                'limite_alumnos' => 500,
                'fecha_inicio' => now(),
                'fecha_vencimiento' => now()->addYear(),
                'precio' => 5900,
                'estatus' => 'activa',
                'observaciones' => 'Licencia demo automática',
            ]
        );

    }
}
