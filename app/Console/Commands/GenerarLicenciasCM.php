<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Licencia;
use App\Models\Sistema;

class GenerarLicenciasCM extends Command
{
    protected $signature = 'cm:generar-licencias';

    protected $description = 'Genera inventario comercial de licencias C&M Comercial';

    public function handle()
    {
        $cm = Sistema::where(
            'codigo',
            'CMCOMERCIAL'
        )->first();

        if (!$cm) {
            $this->error('No existe el sistema CMCOMERCIAL');
            return;
        }

        $planes = [

            ['1 Laptop',1,75,1,250],
            ['1 Laptop',1,75,3,650],
            ['1 Laptop',1,75,6,1300],
            ['1 Laptop',1,75,12,2700],

            ['2 Laptops',2,75,1,450],
            ['2 Laptops',2,75,3,1250],
            ['2 Laptops',2,75,6,2250],
            ['2 Laptops',2,75,12,5200],

            ['3 Laptops',3,75,1,700],
            ['3 Laptops',3,75,3,2150],
            ['3 Laptops',3,75,6,4000],
            ['3 Laptops',3,75,12,8150],

            ['5 Laptops',5,50,1,1000],
            ['5 Laptops',5,50,3,3000],
            ['5 Laptops',5,50,6,5750],
            ['5 Laptops',5,50,12,11500],

            ['Corporativo',999,50,1,1500],
            ['Corporativo',999,50,3,4500],
            ['Corporativo',999,50,6,8500],
            ['Corporativo',999,50,12,16500],

        ];

        $total = 0;

        foreach ($planes as $p) {

            [$plan,$equipos,$cantidad,$meses,$precio] = $p;

            for ($i=1; $i <= $cantidad; $i++) {

                Licencia::create([

                    'escuela_id' => null,

                    'sistema_id' => $cm->id,

                    'codigo' =>
                        'CMC-' .
                        str_pad($meses,2,'0',STR_PAD_LEFT) .
                        'M-' .
                        strtoupper(
                            substr(
                                md5(
                                    uniqid('',true)
                                ),
                                0,
                                10
                            )
                        ),

                    'plan' => $plan,

                    'duracion_meses' => $meses,

                    'limite_alumnos' => null,

                    'cantidad_dispositivos' => $equipos,

                    'fecha_inicio' => null,

                    'fecha_vencimiento' => null,

                    'fecha_venta' => null,

                    'precio' => $precio,

                    'estatus' => Licencia::DISPONIBLE,

                    'observaciones' =>
                        'Inventario Comercial 2027',
                ]);

                $total++;
            }
        }

        $this->info(
            "Se generaron {$total} licencias."
        );
    }
}
