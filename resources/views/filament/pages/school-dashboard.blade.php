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
            <div>🏫 Escuelas Registradas</div>

            <div style="font-size:40px;font-weight:bold;">
                {{ \App\Models\Escuela::count() }}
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
    background:#7c3aed;
    color:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 3px 15px rgba(0,0,0,.15);
">
    <div>📈 Ingresos del Mes</div>

    <div style="font-size:40px;font-weight:bold;">
        ${{ number_format(
            \App\Models\Venta::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('total')
        ,2) }}
    </div>
</div>

<div style="
 background:#0891b2;
 color:white;
 padding:25px;
 border-radius:15px;
 box-shadow:0 3px 15px rgba(0,0,0,.15);
">

 <div>💵 Cobrado este Año</div>

 <div style="font-size:40px;font-weight:bold;">

 ${{ number_format(
 \App\Models\Venta::whereYear('created_at', now()->year)
 ->sum('total')
 ,2) }}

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

<div style="
    background:#ea580c;
    color:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 3px 15px rgba(0,0,0,.15);
">

    <div>🚨 Renovaciones Pendientes</div>

    <div style="font-size:40px;font-weight:bold;">

        {{
            \App\Models\Licencia::whereDate(
                'fecha_vencimiento',
                '<=',
                now()->addDays(15)
            )
            ->where('estatus','activa')
            ->count()
        }}

    </div>

</div>

    </div>

    <div style="
        background:var(--dashboard-bg,#ffffff);
        color:var(--dashboard-text,#111827);
        padding:25px;
        border-radius:15px;
        box-shadow:0 3px 15px rgba(0,0,0,.10);
        margin-bottom:20px;
    ">

        <h2 style="font-size:24px;font-weight:bold;">
            🎓 Bienvenido a SchoolManager Control Center
        </h2>

        <p style="margin-top:15px;">
            Desde este panel podrás administrar escuelas,
            licencias, ventas y controlar los vencimientos
            de cada cliente.
        </p>

    </div>

    <div style="
        background:var(--dashboard-bg,#ffffff);
        color:var(--dashboard-text,#111827);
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

                    <th style="padding:12px;text-align:left;">
                        Escuela
                    </th>

                    <th style="padding:12px;text-align:left;">
                        Plan
                    </th>

                    <th style="padding:12px;text-align:left;">
                        Vence
                    </th>

                    <th style="padding:12px;text-align:left;">
                        Días restantes
                    </th>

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

                   <td style="
    padding:10px;
    border-bottom:1px solid #e5e7eb;
">
    {{ $licencia->escuela->nombre ?? $licencia->nombre_escuela ?? 'Sin escuela' }}
</td>

<td style="
    padding:10px;
    border-bottom:1px solid #e5e7eb;
">

    @if(($licencia->limite_alumnos ?? 0) >= 999999)

        ♾ Ilimitado

    @elseif(($licencia->limite_alumnos ?? 0) == 500)

        🏛 Empresarial 500

    @elseif(($licencia->limite_alumnos ?? 0) == 300)

        👥 Profesional 300

    @else

        🏫 Básico 100

    @endif

</td>

<td style="
    padding:10px;
    border-bottom:1px solid #e5e7eb;
">
    {{ \Carbon\Carbon::parse($licencia->fecha_vencimiento)->format('d/m/Y') }}
</td>

<td style="
    padding:10px;
    border-bottom:1px solid #e5e7eb;
">

    @php
        $dias = now()->startOfDay()->diffInDays(
            \Carbon\Carbon::parse($licencia->fecha_vencimiento)->startOfDay(),
            false
        );
    @endphp

    @if($dias < 0)

        🔴 {{ abs($dias) }} días vencida

    @elseif($dias <= 15)

        🚨 {{ $dias }} días

    @elseif($dias <= 30)

        🟡 {{ $dias }} días

    @else

        🟢 {{ $dias }} días

    @endif

</td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

<div style="
    background:var(--dashboard-bg,#ffffff);
    color:var(--dashboard-text,#111827);
    padding:25px;
    border-radius:15px;
    box-shadow:0 3px 15px rgba(0,0,0,.10);
    margin-top:20px;
">

    <h2 style="
        font-size:22px;
        font-weight:bold;
        margin-bottom:20px;
        color:#16a34a;
    ">
        💰 Últimas Ventas
    </h2>

    <table style="
        width:100%;
        border-collapse:collapse;
    ">

        <thead>
            <tr style="background:#f3f4f6;">

                <th style="padding:12px;text-align:left;">
                    Escuela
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

            @foreach(
                \App\Models\Venta::latest()
                ->take(5)
                ->get()
                as $venta
            )

            <tr>

                <td style="
                    padding:10px;
                    border-bottom:1px solid #e5e7eb;
                ">
                    {{ $venta->escuela->nombre ?? 'Sin escuela' }}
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
                    {{ \Carbon\Carbon::parse($venta->created_at)->format('d/m/Y') }}
                </td>

            </tr>

            @endforeach

        </tbody>

    </table>

</div>


</x-filament-panels::page>
