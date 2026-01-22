@extends('layouts.app')

@section('content')
@php
function renderTareas($tareas, $faseId, $parentId = null, $nivel = 0, $proyectoId) {
    foreach (
        $tareas
            ->where('idfase', $faseId)
            ->where('tareapadre', $parentId)
        as $t
    ) {

        $padding = 20 + ($nivel * 25);
@endphp

<tr class="fase-{{ $faseId }} d-none {{ $nivel == 0 ? 'fw-semibold' : '' }}">
    <td>{{ $proyectoId }}</td>

    <td style="padding-left: {{ $padding }}px">
        {{ $nivel > 0 ? '└── ' : '' }} {{ $t->tarea }}
    </td>

    <td>{{ $t->responsable ?? '-' }}</td>
    <td>{{ $t->estado }}</td>
    <td>{{ $t->fechaini ?? '-' }}</td>
    <td>{{ $t->fechafin ?? '-' }}</td>
    <td>{{ $t->fechainiprevista ?? '-' }}</td>
    <td>{{ $t->fechafinprevista ?? '-' }}</td>
    <td>{{ $t->prioridad ?? '-' }}</td>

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
        // 🔁 Renderizar hijas y sub-hijas
        renderTareas($tareas, $faseId, $t->idtarea, $nivel + 1, $proyectoId);
    }
}
@endphp

<div class="container-fluid px-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">
            Cronograma del Proyecto: {{ $proyecto->descripcion }}
        </h5>

        <a href="{{ route('proyectos.show', $proyecto->idproyecto) }}"
           class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
    </div>

    <!-- TABLA -->
    <div class="card shadow-sm">
        <div class="card-body p-0">

            <table class="table table-bordered align-middle mb-0">
                <thead class="table-primary">
                    <tr>
                        <th>Proyecto</th>
                        <th>Descripción</th>
                        <th>ID Responsable</th>
                        <th>Estado</th>
                        <th>Inicio</th>
                        <th>Fin</th>
                        <th>Inicio Previsto</th>
                        <th>Fin Previsto</th>
                        <th>Prioridad</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody>

                @foreach($fases as $fase)

                    <!-- ================= FASE ================= -->
                    <tr class="table-secondary fw-bold">
                        <td>{{ $proyecto->idproyecto }}</td>

                        <td colspan="8"
                            style="cursor:pointer"
                            onclick="toggleFase({{ $fase->idfase }})">

                            <i class="bi bi-caret-right-fill me-2"
                               id="icon-fase-{{ $fase->idfase }}"></i>

                            {{ $fase->descripcion }}
                        </td>

                        <td class="text-center">
                            <button
                                type="button"
                                class="btn btn-success btn-sm"
                                title="Agregar tarea"
                                onclick="event.stopPropagation(); abrirModalTarea({{ $fase->idfase }})">
                                <i class="bi bi-plus-circle"></i>
                            </button>
                        </td>
                    </tr>

                    <!-- ================= TAREAS ================= -->
                    @php
                        renderTareas(
                            $tareas,
                            $fase->idfase,
                            null,
                            0,
                            $proyecto->idproyecto
                        );
                    @endphp

                @endforeach

                @if($tareas->isEmpty())
                    <tr>
                        <td colspan="10" class="text-center text-muted py-4">
                            No hay tareas registradas para este proyecto
                        </td>
                    </tr>
                @endif

                </tbody>
            </table>

        </div>
    </div>

</div>

<!-- ================= SCRIPT COLLAPSE ================= -->
<script>
function toggleFase(idFase) {

    const filas = document.querySelectorAll('.fase-' + idFase);
    const icon  = document.getElementById('icon-fase-' + idFase);

    let visible = false;

    filas.forEach(fila => {
        if (!fila.classList.contains('d-none')) visible = true;
    });

    filas.forEach(fila => fila.classList.toggle('d-none'));

    icon.classList.toggle('bi-caret-right-fill', visible);
    icon.classList.toggle('bi-caret-down-fill', !visible);
}
</script>

<!-- MODAL NUEVA TAREA -->
<div class="modal fade" id="modalTarea" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" action="{{ route('tareas.store') }}">
      @csrf

      <input type="hidden" name="idfase" id="modal_idfase">
      <input type="hidden" name="tareapadre" value="">

      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">➕ Nueva tarea</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Nombre de la tarea</label>
            <input type="text" name="tarea" class="form-control" required>
          </div>

          <div class="form-check mt-2">
              <input
                  class="form-check-input"
                  type="checkbox"
                  name="permite_subtareas"
                  id="permite_subtareas"
                  value="1">

              <label class="form-check-label" for="permite_subtareas">
                  Esta tarea tendrá subtareas
              </label>
          </div>
        </div>

        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button class="btn btn-success">Guardar</button>
        </div>
      </div>
    </form>
  </div>
</div>

<script>
function abrirModalTarea(idFase) {

    document.getElementById('modal_idfase').value = idFase;

    const modal = new bootstrap.Modal(
        document.getElementById('modalTarea')
    );

    modal.show();
}
</script>

@endsection
