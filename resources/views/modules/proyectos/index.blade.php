@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">

    <!-- MENSAJES -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show py-2" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-warning alert-dismissible fade show py-2" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0 fw-bold">Listado de Proyectos</h5>

        <a href="{{ route('proyectos.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Nuevo Proyecto
        </a>
    </div>

    <!-- TABLA -->
    <div class="card shadow-sm">
        <div class="card-body p-0">

            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-primary">
                    <tr>
                        <th>ID</th>
                        <th>Descripción</th>
                        <th>Prioridad</th>
                        <th>Estrategia</th>
                        <th>Área</th>
                        <th>Cadena</th>
                        <th>responsable</th>
                        <th>Sponsor</th>
                        <th>Presupuesto</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($proyectos as $p)
                        <tr>
                            <td>{{ $p->idproyecto }}</td>
                            <td>{{ $p->descripcion }}</td>
                            <td>
    @php
        $color = match($p->prioridad) {
            'Baja'  => 'bg-primary',
            'Media' => 'bg-warning text-dark',
            'Alta'  => 'bg-danger',
            default => 'bg-secondary'
        };
    @endphp

    <span class="badge {{ $color }}">
        {{ $p->prioridad }}
    </span>
</td>

                            <td>{{ $p->estrategia }}</td>
                            <td>{{ $p->area }}</td>
                            <td>{{ $p->cadena }}</td>
                            <td>{{ $p->lider }}</td>
                            <td>{{ $p->sponsor }}</td>
                            <td class="fw-semibold">
                                ${{ number_format($p->presupuesto, 2) }}
                            </td>

                            <!-- ACCIONES -->
                            <td class="text-center">
                                <div class="d-inline-flex align-items-center gap-2">

                                    <!-- VER -->
                                    <a href="{{ route('proyectos.show', $p->idproyecto) }}"
                                       class="btn btn-outline-info btn-sm"
                                       title="Ver">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <!-- EDITAR -->
                                    <a href="{{ route('proyectos.edit', $p->idproyecto) }}"
                                       class="btn btn-outline-primary btn-sm"
                                       title="Editar">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <!-- ELIMINAR -->
                                    <form action="{{ route('proyectos.destroy', $p->idproyecto) }}"
                                          method="POST"
                                          class="m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-outline-danger btn-sm"
                                                title="Eliminar"
                                                onclick="return confirm('¿Eliminar proyecto?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted py-3">
                                No existen proyectos registrados
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
    </div>
</div>
@endsection
