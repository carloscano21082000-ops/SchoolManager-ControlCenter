<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Licencia;
use Carbon\Carbon;

class ActualizarLicenciasVencidas extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'licencias:actualizar-vencidas';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Actualiza automáticamente las licencias vencidas';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $vencidas = Licencia::where(
                'estatus',
                Licencia::ACTIVA
            )
            ->whereNotNull('fecha_vencimiento')
            ->where(
                'fecha_vencimiento',
                '<',
                Carbon::now()
            )
            ->get();

        $contador = 0;

        foreach ($vencidas as $licencia) {

            $licencia->estatus = Licencia::VENCIDA;

            $licencia->save();

            $contador++;
        }

        $this->info(
            "Se actualizaron {$contador} licencias vencidas."
        );

        return Command::SUCCESS;
    }
}