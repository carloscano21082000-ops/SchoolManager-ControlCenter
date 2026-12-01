<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\Venta;

class ReporteVentas extends Page
{
    protected string $view = 'filament.pages.reporte-ventas';

    public $ventas;

    public $totalVentas;

    public $cantidadVentas;

    public function mount(): void
    {
        $this->ventas = Venta::with('escuela')
            ->latest()
            ->get();

        $this->cantidadVentas = $this->ventas->count();

        $this->totalVentas = $this->ventas->sum('total');
    }
}
