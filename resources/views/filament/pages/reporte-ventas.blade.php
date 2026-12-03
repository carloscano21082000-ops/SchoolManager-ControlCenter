<x-filament-panels::page>

<div style="
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:20px;
margin-bottom:30px;
">

    <div style="
    background:#16a34a;
    color:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 3px 15px rgba(0,0,0,.15);
    ">
        <div>💰 Ventas Totales</div>

        <div style="font-size:40px;font-weight:bold;">
            ${{ number_format($this->totalVentas, 2) }}
        </div>
    </div>

    <div style="
    background:#2563eb;
    color:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 3px 15px rgba(0,0,0,.15);
    ">
        <div>📊 Cantidad de Ventas</div>

        <div style="font-size:40px;font-weight:bold;">
            {{ $this->cantidadVentas }}
        </div>
    </div>

    <div style="
    background:#7c3aed;
    color:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 3px 15px rgba(0,0,0,.15);
    ">
        <div>📈 Ticket Promedio</div>

        <div style="font-size:40px;font-weight:bold;">
            $
            {{
                $this->cantidadVentas > 0
                ? number_format($this->totalVentas / $this->cantidadVentas, 2)
                : '0.00'
            }}
        </div>
    </div>

</div>

<div style="
background:white;
border-radius:15px;
padding:25px;
box-shadow:0 3px 15px rgba(0,0,0,.10);
">

    <h2 style="
    font-size:24px;
    font-weight:bold;
    margin-bottom:20px;
    ">
        💰 Historial de Ventas
    </h2>

    <table style="
    width:100%;
    border-collapse:collapse;
    ">

        <thead>

            <tr style="background:#f3f4f6;">

                <th style="padding:12px;text-align:left;">
                    Cliente
                </th>

                <th style="padding:12px;text-align:left;">
                    Concepto
                </th>

                <th style="padding:12px;text-align:left;">
                    Total
                </th>

                <th style="padding:12px;text-align:left;">
                    Fecha
                </th>

            </tr>

        </thead>

        <tbody>

            @forelse($this->ventas as $venta)

                <tr>

                    <td style="
                    padding:10px;
                    border-bottom:1px solid #e5e7eb;
                    ">
                        {{ $venta->escuela?->nombre ?? 'Sin cliente' }}
                    </td>

                    <td style="
                    padding:10px;
                    border-bottom:1px solid #e5e7eb;
                    ">
                        {{ $venta->concepto }}
                    </td>

                    <td style="
                    padding:10px;
                    border-bottom:1px solid #e5e7eb;
                    font-weight:bold;
                    color:#16a34a;
                    ">
                        ${{ number_format($venta->total, 2) }}
                    </td>

                    <td style="
                    padding:10px;
                    border-bottom:1px solid #e5e7eb;
                    ">
                        {{ $venta->created_at?->format('d/m/Y') }}
                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="4"
                        style="
                        text-align:center;
                        padding:20px;
                        ">
                        No hay ventas registradas.
                    </td>

                </tr>

            @endforelse

        </tbody>

    </table>

</div>

</x-filament-panels::page>
