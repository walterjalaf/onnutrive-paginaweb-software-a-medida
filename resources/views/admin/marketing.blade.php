@extends('layouts.admin')

@section('title', 'Panel de Administración')

@section('content')
    
<div class="panel">
    <h1 class="mb-4">Panel de Marketing</h1>

    {{-- SECCIÓN DE CONTADORES --}}
    <h3 class="mt-5">Contadores Rápidos</h3>
    {{-- CAMBIO: Añadimos 'justify-content-center' para centrar las columnas --}}
    <div class="row mb-5 justify-content-center"> 
        <div class="col-md-4 col-lg-3"> {{-- CAMBIO: Ajustamos el ancho de la columna --}}
            <div class="card text-white bg-info">
                <div class="card-header text-center">Clicks Totales</div>
                <div class="card-body text-center">
                    <p class="card-text fs-1 fw-bold">{{ $totalClicks }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-lg-3"> {{-- CAMBIO: Ajustamos el ancho de la columna --}}
            <div class="card text-white bg-secondary">
                <div class="card-header text-center">Clicks de Hoy</div>
                <div class="card-body text-center">
                    <p class="card-text fs-1 fw-bold">{{ $totalClicksHoy }}</p>
                </div>
            </div>
        </div>
    </div>

    

    {{-- TABLAS DE POPULARIDAD --}}
    <div class="row mt-5">
        {{-- ... tus 4 tablas de popularidad no necesitan cambios ... --}}
        <h3>Estadísticas de los últimos 30 días</h3>
        <div class="col-md-6">
            <h3>Planes más Populares</h3>
            <table class="table bg-white rounded shadow-sm">
                <thead><tr><th>Plan</th><th>Clics totales</th></tr></thead>
                <tbody>@foreach($planesConClicks as $click)<tr><td>{{ $click['product'] }}</td><td>{{ $click['count'] }}</td></tr>@endforeach</tbody>
            </table>
        </div>
        <div class="col-md-6">
            <h3>Postres más Populares</h3>
            <table class="table bg-white rounded shadow-sm">
                <thead><tr><th>Postre</th><th>Clics totales</th></tr></thead>
                <tbody>@foreach($postresConClicks as $click)<tr><td>{{ $click['product'] }}</td><td>{{ $click['count'] }}</td></tr>@endforeach</tbody>
            </table>
        </div>
    </div>
    <div class="row mt-4">
        <div class="col-md-6">
            <h3>Budines más Populares</h3>
            <table class="table bg-white rounded shadow-sm">
                <thead><tr><th>Budin</th><th>Clics totales</th></tr></thead>
                <tbody>@foreach($budinesConClicks as $click)<tr><td>{{ $click['product'] }}</td><td>{{ $click['count'] }}</td></tr>@endforeach</tbody>
            </table>
        </div>
        <div class="col-md-6">
            <h3>Snacks más Populares</h3>
            <table class="table bg-white rounded shadow-sm">
                <thead><tr><th>Snack</th><th>Clics totales</th></tr></thead>
                <tbody>@foreach($snacksConClicks as $click)<tr><td>{{ $click['product'] }}</td><td>{{ $click['count'] }}</td></tr>@endforeach</tbody>
            </table>
        </div>
    </div>
    
    {{-- GRÁFICOS --}}
    <div class="row mt-5">
        {{-- ... tus gráficos no necesitan cambios ... --}}
        <div class="col-md-6 offset-md-3">
            <h3>Clics por Mes (último año)</h3>
            <div class="bg-white p-3 rounded shadow-sm"><canvas id="clicksPorMesChart"></canvas></div>
        </div>
    </div>
</div>
@endsection
    
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Gráfico de Clics por Hora

    // Gráfico de Clics por Mes
    new Chart(document.getElementById('clicksPorMesChart'), {
        type: 'line',
        data: {
            labels: Object.keys(@json($clicksPorMes)),
            datasets: [{
                label: 'Clics',
                data: Object.values(@json($clicksPorMes)),
                borderColor: 'rgba(75, 192, 192, 1)',
                tension: 0.1
            }]
        }
    });
</script>
@endpush