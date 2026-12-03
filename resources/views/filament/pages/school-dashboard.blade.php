<x-filament-panels::page>

<div style="
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:20px;
margin-bottom:30px;
">

    <div style="
    background:#2563eb;
    color:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 3px 15px rgba(0,0,0,.15);
    ">
        <div>👥 Clientes Registrados</div>

        <div style="font-size:40px;font-weight:bold;">
            {{ \App\Models\Escuela::count() }}
        </div>
    </div>

    <div style="
    background:#7c3aed;
    color:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 3px 15px rgba(0,0,0,.15);
    ">
        <div>🖥️ Sistemas</div>

        <div style="font-size:40px;font-weight:bold;">
            {{ \App\Models\Sistema::count() }}
        </div>
    </div>

    <div style="
    background:#0891b2;
    color:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 3px 15px rgba(0,0,0,.15);
    ">
        <div>📋 Planes</div>

        <div style="font-size:40px;font-weight:bold;">
            {{ \App\Models\Plan::count() }}
        </div>
    </div>

    <div style="
    background:#16a34a;
    color:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 3px 15px rgba(0,0,0,.15);
    ">
        <div>🔑 Licencias Activas</div>

        <div style="font-size:40px;font-weight:bold;">
            {{ \App\Models\Licencia::where('estatus','activa')->count() }}
        </div>
    </div>

    <div style="
    background:#f59e0b;
    color:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 3px 15px rgba(0,0,0,.15);
    ">
        <div>⚠️ Próximas a vencer</div>

        <div style="font-size:40px;font-weight:bold;">
            {{
            \App\Models\Licencia::whereDate(
                'fecha_vencimiento',
                '<=',
                now()->addDays(30)
            )->count()
            }}
        </div>
    </div>

    <div style="
    background:#dc2626;
    color:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 3px 15px rgba(0,0,0,.15);
    ">
        <div>💰 Ventas Totales</div>

        <div style="font-size:40px;font-weight:bold;">
            ${{ number_format(\App\Models\Venta::sum('total'),2) }}
        </div>
    </div>

    <div style="
    background:#10b981;
    color:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 3px 15px rgba(0,0,0,.15);
    ">
        <div>📈 Ingresos del Mes</div>

        <div style="font-size:40px;font-weight:bold;">
            ${{
                number_format(
                    \App\Models\Venta::whereMonth('created_at', now()->month)
                        ->whereYear('created_at', now()->year)
                        ->sum('total'),
                    2
                )
            }}
        </div>
    </div>

    <div style="
    background:#991b1b;
    color:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 3px 15px rgba(0,0,0,.15);
    ">
        <div>🔴 Licencias Vencidas</div>

        <div style="font-size:40px;font-weight:bold;">
            {{ \App\Models\Licencia::whereDate('fecha_vencimiento', '<', now())->count() }}
        </div>
    </div>

</div>

<div style="
background:var(--dashboard-bg,#ffffff);
padding:25px;
border-radius:15px;
box-shadow:0 3px 15px rgba(0,0,0,.10);
margin-bottom:20px;
">

    <h2 style="
    font-size:24px;
    font-weight:bold;
    margin-bottom:15px;
    ">
        🚀 Bienvenido a C&M Control Center
    </h2>

    <p>
        Desde este panel podrás administrar sistemas,
        clientes, planes, licencias, ventas y controlar
        los vencimientos de todos tus productos.
    </p>

</div>

<div style="
background:var(--dashboard-bg,#ffffff);
padding:25px;
border-radius:15px;
box-shadow:0 3px 15px rgba(0,0,0,.10);
">

    <h2 style="
    font-size:22px;
    font-weight:bold;
    margin-bottom:20px;
    color:#dc2626;
    ">
        ⚠️ Licencias próximas a vencer
    </h2>

    <table style="
    width:100%;
    border-collapse:collapse;
    ">

        <thead>
            <tr style="background:#f3f4f6;">
                <th style="padding:12px;text-align:left;">Cliente</th>
                <th style="padding:12px;text-align:left;">Sistema</th>
                <th style="padding:12px;text-align:left;">Plan</th>
                <th style="padding:12px;text-align:left;">Vence</th>
            </tr>
        </thead>

        <tbody>

            @foreach(
                \App\Models\Licencia::where('estatus','activa')
                    ->whereDate('fecha_vencimiento','<=',now()->addDays(30))
                    ->orderBy('fecha_vencimiento')
                    ->take(5)
                    ->get()
                as $licencia
            )

            <tr>

                <td style="padding:10px;border-bottom:1px solid #e5e7eb;">
                    {{ $licencia->escuela->nombre ?? 'Sin cliente' }}
                </td>

                <td style="padding:10px;border-bottom:1px solid #e5e7eb;">
                    {{ $licencia->sistema->nombre ?? 'Sin sistema' }}
                </td>

                <td style="padding:10px;border-bottom:1px solid #e5e7eb;">
                    {{ $licencia->plan }}
                </td>

                <td style="padding:10px;border-bottom:1px solid #e5e7eb;">
                    {{ \Carbon\Carbon::parse($licencia->fecha_vencimiento)->format('d/m/Y') }}
                </td>

            </tr>

            @endforeach

        </tbody>

    </table>

</div>

</x-filament-panels::page>
