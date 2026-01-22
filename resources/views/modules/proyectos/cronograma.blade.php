@extends('layouts.app')

@section('content')

@php
/* =====================================================
   RESUMEN DE FECHAS POR FASE (SEGURO PHP 8.2)
   ===================================================== */
function resumenFase($tareas, $faseId)
{
    $inicio = null;
    $fin = null;
    $inicioPrev = null;
    $finPrev = null;

    foreach ($tareas as $t) {

        $idFase =
            $t->idfase
            ?? $t->fase
            ?? $t->id_fase
            ?? null;

        if ((int)$idFase !== (int)$faseId) continue;

        $fechaini  = $t->fechaini ?? null;
        $fechafin  = $t->fechafin ?? null;
        $iniPrev   = $t->fechainiprevista ?? null;
        $finPrev   = $t->fechafinprevista ?? null;

        if ($fechaini) {
            $inicio = is_null($inicio) ? $fechaini : min($inicio, $fechaini);
        }

        if ($fechafin) {
            $fin = is_null($fin) ? $fechafin : max($fin, $fechafin);
        }

        if ($iniPrev) {
            $inicioPrev = is_null($inicioPrev) ? $iniPrev : min($inicioPrev, $iniPrev);
        }

        if ($finPrev) {
            $finPrev = is_null($finPrev) ? $finPrev : max($finPrev, $finPrev);
        }
    }

    return [
        'inicio'     => $inicio,
        'fin'        => $fin,
        'inicioPrev' => $inicioPrev,
        'finPrev'    => $finPrev,
    ];
}

/* =====================================================
   RENDER DE TAREAS Y SUBTAREAS
   ===================================================== */
function renderTareas($tareas, $faseId, $proyectoId, $parentId = null, $nivel = 0)
{
    foreach ($tareas as $t) {

        $idFase =
            $t->idfase
            ?? $t->fase
            ?? $t->id_fase
            ?? null;

        $tareaPadre =
            $t->tareapadre
            ?? $t->tarea_padre
            ?? null;

        if ((int)$idFase !== (int)$faseId) continue;

        if (
            (!is_null($parentId) && (int)$tareaPadre !== (int)$parentId)
            || (is_null($parentId) && !is_null($tareaPadre))
        ) continue;

        $padding = 25 + ($nivel * 25);
@endphp

<tr class="fase-{{ $faseId }} d-none">
    <td>{{ $proyectoId }}</td>
    <td style="padding-left: {{ $padding }}px">
        {!! $nivel > 0 ? '└── ' : '' !!}
        {{ $t->tarea ?? '—' }}
    </td>
    <td>{{ $t->responsable ?? '-' }}</td>
    <td>{{ $t->estado ?? '-' }}</td>
    <td>{{ $t->fechaini ?? '-' }}</td>
    <td>{{ $t->fechafin ?? '-' }}</td>
    <td>{{ $t->fechainiprevista ?? '-' }}</td>
    <td>{{ $t->fechafinprevista ?? '-' }}</td>
    <td class="text-center">{{ $t->porcentaje ?? 0 }}%</td>
    <td class="text-center">
        <button class="btn btn-outline-primary btn-sm">
            <i class="bi bi-pencil"></i>
        </button>
        <button class="btn btn-outline-danger btn-sm">
            <i class="bi bi-trash"></i>
        </button>
    </td>
</tr>

@php
        renderTareas(
            $tareas,
            $faseId,
            $proyectoId,
            $t->idtarea ?? null,
            $nivel + 1
        );
    }
}



/* =====================================================
   CALCULO REAL DEL PROYECTO
   ===================================================== */@endphp
@php
$faseInicio = $fases->sortBy('idfase')->first();
$faseFin    = $fases->sortByDesc('idfase')->first();

$resInicio = $faseInicio
    ? resumenFase($tareas, $faseInicio->idfase)
    : null;

$resFin = $faseFin
    ? resumenFase($tareas, $faseFin->idfase)
    : null;

$inicioProyecto =
    $resInicio['inicio']
    ?? $resInicio['inicioPrev']
    ?? '-';

$finProyecto =
    $resFin['fin']
    ?? $resFin['finPrev']
    ?? '-';
@endphp


<div class="container-fluid px-4">

    <div class="d-flex justify-content-between mb-3">
        <h5 class="fw-bold">
            Cronograma del Proyecto: {{ $proyecto->descripcion }}
        </h5>

        <a href="{{ route('proyectos.show', $proyecto->idproyecto) }}"
           class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">

            <table class="table table-bordered align-middle mb-0">
                <thead class="table-primary">
                <tr>
                    <th>Proyecto</th>
                    <th>Descripción</th>
                    <th>Responsable</th>
                    <th>Estado</th>
                    <th>Inicio</th>
                    <th>Fin</th>
                    <th>Inicio Previsto</th>
                    <th>Fin Previsto</th>
                    <th>% Avance</th>
                    <th>Acciones</th>
                </tr>
                </thead>

                <tbody>

                <!-- RESUMEN GENERAL DEL PROYECTO -->
                <tr class="table-primary fw-bold">
                    <td>{{ $proyecto->idproyecto }}</td>
                    <td>PROYECTO</td>
                    <td>
    {{ 
        $tareas->first()->ResponsableP
        ?? '-'
    }}
</td>
                    <td>{{ $proyecto->estado ?? 'En progreso' }}</td>
                    <td>{{ $inicioProyecto }}</td>
                    <td>{{ $finProyecto }}</td>
                    <td>{{ $proyecto->fechainiprevista ?? '-' }}</td>
                    <td>{{ $proyecto->fechafinprevista ?? '-' }}</td>
                    <td class="text-center">{{ $proyecto->porcentaje ?? 0 }}%</td>
                    <td></td>
                </tr>

                @foreach($fases as $fase)

                    @php
                        $resumen = resumenFase($tareas, $fase->idfase);
                    @endphp

                    <!-- FASE -->
                    <tr class="table-secondary fw-bold">
                        <td>{{ $proyecto->idproyecto }}</td>
                        <td style="cursor:pointer"
                            onclick="toggleFase({{ $fase->idfase }})">
                            <i class="bi bi-caret-right-fill me-2"
                               id="icon-fase-{{ $fase->idfase }}"></i>
                            {{ $fase->descripcion }}
                        </td>
                        <td></td>
                        <td>Fase</td>
                        <td>{{ $resumen['inicio'] ?? '-' }}</td>
                        <td>{{ $resumen['fin'] ?? '-' }}</td>
                        <td>{{ $resumen['inicioPrev'] ?? '-' }}</td>
                        <td>{{ $resumen['finPrev'] ?? '-' }}</td>
                        <td class="text-center">100%</td>
                        <td class="text-center">
                            <button class="btn btn-success btn-sm"
                                    onclick="event.stopPropagation();">
                                <i class="bi bi-plus-circle"></i>
                            </button>
                        </td>
                    </tr>

                    <!-- TAREAS -->
                    @php
                        renderTareas(
                            $tareas,
                            $fase->idfase,
                            $proyecto->idproyecto
                        );
                    @endphp

                @endforeach

                @if($tareas->isEmpty())
                    <tr>
                        <td colspan="10" class="text-center text-muted py-4">
                            No hay tareas registradas
                        </td>
                    </tr>
                @endif

                </tbody>
            </table>

        </div>
    </div>
</div>

<script>
function toggleFase(idFase) {
    const filas = document.querySelectorAll('.fase-' + idFase);
    const icon  = document.getElementById('icon-fase-' + idFase);

    let visible = false;

    filas.forEach(f => {
        if (!f.classList.contains('d-none')) visible = true;
    });

    filas.forEach(f => f.classList.toggle('d-none'));

    icon.classList.toggle('bi-caret-right-fill', visible);
    icon.classList.toggle('bi-caret-down-fill', !visible);
}
</script>

@endsection
