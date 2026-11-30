<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">

<title>Licencia SchoolManager</title>

<style>

body{
    background:#f3f4f6;
    font-family:Arial,sans-serif;
    padding:40px;
}

.card{
    max-width:800px;
    margin:auto;
    background:white;
    border-radius:20px;
    padding:30px;
    box-shadow:0 0 30px rgba(0,0,0,.10);
}

h1{
    color:#2563eb;
}

.codigo{
    font-size:32px;
    font-weight:bold;
    color:#059669;
    margin-bottom:20px;
}

.item{
    padding:12px;
    font-size:18px;
    border-bottom:1px solid #eee;
}

.estado-ok{
    color:#10b981;
    font-weight:bold;
}

.estado-used{
    color:#ef4444;
    font-weight:bold;
}

</style>

</head>

<body>

<div class="card">

<h1>🔑 Licencia SchoolManager</h1>

<div class="codigo">
    {{ $licencia->codigo }}
</div>

<div class="item">
    <strong>Plan:</strong>
    {{ $licencia->plan }}
</div>

<div class="item">
    <strong>Alumnos:</strong>

    @if($licencia->limite_alumnos >= 999999)
        ♾ Ilimitado
    @else
        {{ number_format($licencia->limite_alumnos) }}
    @endif

</div>

<div class="item">
    <strong>Duración:</strong>
    {{ $licencia->duracion_meses }} meses
</div>

<div class="item">
    <strong>Precio:</strong>
    ${{ number_format($licencia->precio,2) }}
</div>

<div class="item">
    <strong>Cliente:</strong>
    {{ $licencia->cliente }}
</div>

<div class="item">
    <strong>Fecha de venta:</strong>
    {{ $licencia->fecha_venta }}
</div>

<div class="item">

@if($licencia->usado)

<span class="estado-used">
🔴 LICENCIA UTILIZADA
</span>

@else

<span class="estado-ok">
✅ LICENCIA DISPONIBLE
</span>

@endif

</div>

</div>

</body>
</html>
