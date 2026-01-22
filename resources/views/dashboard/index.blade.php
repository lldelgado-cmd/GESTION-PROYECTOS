@extends('layouts.app')

@section('content')

<div class="grid">
    <div class="card">
        <h3>Total Proyectos</h3>
        <h2>{{ $kpis->totalProyectos }}</h2>
    </div>
    <div class="card">
        <h3>En ejecución</h3>
        <h2>{{ $kpis->enEjecucion }}</h2>
    </div>
    <div class="card">
        <h3>Pendientes</h3>
        <h2>{{ $kpis->pendientes }}</h2>
    </div>
    <div class="card">
        <h3>Finalizados</h3>
        <h2>{{ $kpis->finalizados }}</h2>
    </div>
</div>

<br>

<div class="grid" style="grid-template-columns: 2fr 1fr;">
    <div class="card">
        <h3>Proyectos por estado</h3>
        <canvas id="estadoChart"></canvas>
    </div>

    <div class="card">
        <h3>Últimos proyectos</h3>
        <table>
            <thead>
                <tr>
                    <th>Proyecto</th>
                    <th>Estado</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($ultimos as $p)
                <tr>
                    <td>{{ $p->descripcion }}</td>
                    <td>{{ $p->estado }}</td>
                    <td>{{ $p->fecha }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
const ctx = document.getElementById('estadoChart');

new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: {!! json_encode(array_column($porEstado, 'estado')) !!},
        datasets: [{
            data: {!! json_encode(array_column($porEstado, 'total')) !!}
        }]
    }
});
</script>

@endsection
