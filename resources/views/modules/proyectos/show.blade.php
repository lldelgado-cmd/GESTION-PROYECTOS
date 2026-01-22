@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">

    <!-- ================= HEADER ================= -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0">
            <i class="bi bi-kanban-fill me-2"></i>
            Dashboard del Proyecto
        </h4>

        <div class="d-flex gap-2">
            <a href="{{ route('proyectos.cronograma', $proyecto->idproyecto) }}"
               class="btn btn-outline-primary btn-sm">
                <i class="bi bi-diagram-3"></i> Ver Cronograma
            </a>

            <a href="{{ route('proyectos.index') }}"
               class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Regresar
            </a>
        </div>
    </div>

    <!-- ================= INFO GENERAL ================= -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">

                <div class="col-md-3">
                    <strong>Proyecto</strong>
                    <div>{{ $proyecto->descripcion }}</div>
                </div>

                <div class="col-md-2">
                    <strong>Estado</strong><br>
                    <span class="badge bg-info">{{ $proyecto->estado ?? 'N/A' }}</span>
                </div>

                <div class="col-md-2">
                    <strong>Prioridad</strong><br>

                    @php
                        // Limpiar valor y asignar color según prioridad
                        $prioridad = trim($proyecto->Prioridad ?? '');
                        $colorProyecto = match($prioridad) {
                            'Bajo'  => 'bg-primary',
                            'Media' => 'bg-warning text-dark',
                            'Alta'  => 'bg-danger',
                            default => 'bg-secondary'
                        };
                    @endphp

                    <span class="badge {{ $colorProyecto }}">
                        {{ $prioridad ?: 'N/A' }}
                    </span>
                </div>

                <div class="col-md-2">
                    <strong>Líder</strong>
                    <div>{{ $proyecto->lider ?? '-' }}</div>
                </div>

                <div class="col-md-3">
                    <strong>Sponsor</strong>
                    <div>{{ $proyecto->sponsor ?? '-' }}</div>
                </div>

            </div>
        </div>
    </div>

   <!-- ================= KPIs ================= -->
<div class="row g-3 mb-4">

    <!-- Total de Tareas -->
    <div class="col-md-3">
        <div class="card shadow-sm text-center h-100">
            <div class="card-body">
                <small class="text-muted">Total de Tareas</small>
                <h4 class="fw-bold mt-1">{{ $tareas->count() }}</h4>
            </div>
        </div>
    </div>

    <!-- Riesgo / Vencidas -->
    <div class="col-md-3">
        <div class="card shadow-sm text-center h-100">
            <div class="card-body">
                <small class="text-muted">Riesgo / Vencidas</small>
                <h4 class="fw-bold text-danger mt-1">
                    {{
                        $tareas->filter(fn($t) =>
                            in_array($t->estado_tiempo, ['Riesgo', 'Vencida'])
                        )->count()
                    }}
                </h4>
            </div>
        </div>
    </div>

    <!-- Días Programados -->
    <div class="col-md-3">
        <div class="card shadow-sm text-center h-100">
            <div class="card-body">
                <small class="text-muted">Días Programados</small>
                <h4 class="fw-bold text-primary mt-1">
                    {{ $diasProgramados ?? 0 }}
                </h4>
            </div>
        </div>
    </div>

    <!-- Días Ejecutados -->
    <div class="col-md-3">
        <div class="card shadow-sm text-center h-100">
            <div class="card-body">
                <small class="text-muted">Días Ejecutados</small>
                <h4 class="fw-bold text-success mt-1">
                    {{ $diasEjecutados ?? 0 }}
                </h4>
            </div>
        </div>
    </div>

</div>


    <!-- ================= TAREAS ================= -->
    <div class="card shadow-sm mb-4">
        <div class="card-header fw-semibold bg-dark text-white">
            Tareas del Cronograma (Riesgo / Vencidas)
        </div>

        <div class="card-body p-0">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Tarea</th>
                        <th>Fase</th>
                        <th>Responsable</th>
                        <th>Estado</th>
                        <th>Fin Previsto</th>
                        <th>Fin Real</th>
                        <th>Días Atraso</th>
                    </tr>
                </thead>

                <tbody>
                @forelse(
                    $tareas->filter(fn($t) =>
                        in_array($t->estado_tiempo, ['Riesgo', 'Vencida'])
                    )
                as $tarea)

                @php
                    $diasAtraso = null;
                    if ($tarea->fechafinprevista) {
                        if ($tarea->fechafin && $tarea->fechafin > $tarea->fechafinprevista) {
                            $diasAtraso = \Carbon\Carbon::parse($tarea->fechafinprevista)
                                ->diffInDays(\Carbon\Carbon::parse($tarea->fechafin));
                        } elseif (!$tarea->fechafin && now()->gt($tarea->fechafinprevista)) {
                            $diasAtraso = \Carbon\Carbon::parse($tarea->fechafinprevista)
                                ->diffInDays(now());
                        }
                    }
                @endphp

                    <tr>
                        <td>{{ $tarea->tarea }}</td>
                        <td>{{ $tarea->fase ?? '-' }}</td>
                        <td>{{ $tarea->responsable ?? '-' }}</td>

                        <td>
                            <span class="badge {{ $tarea->color_tiempo }}">
                                {{ $tarea->estado_tiempo }}
                            </span>
                        </td>

                        <td>
                            {{ $tarea->fechafinprevista
                                ? \Carbon\Carbon::parse($tarea->fechafinprevista)->format('Y-m-d')
                                : '—'
                            }}
                        </td>

                        <td>
                            {{ $tarea->fechafin
                                ? \Carbon\Carbon::parse($tarea->fechafin)->format('Y-m-d')
                                : '—'
                            }}
                        </td>

                        <td class="fw-bold text-danger text-center">
                            {{ $diasAtraso !== null ? $diasAtraso . ' días' : '—' }}
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-3">
                            No hay tareas en riesgo o vencidas
                        </td>
                    </tr>
                @endforelse
                </tbody>

            </table>
        </div>
    </div>

</div>
@endsection
