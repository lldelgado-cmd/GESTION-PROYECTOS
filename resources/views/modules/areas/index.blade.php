@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">



    <!-- MENSAJES -->
    @if(session('success'))
        <div class="alert alert-success py-2">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger py-2">
            {{ session('error') }}
        </div>
    @endif
    <div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0 fw-bold">Listado de Áreas</h5>

    <button class="btn btn-primary"
            onclick="openCreate()">
        <i class="bi bi-plus-circle"></i> Nueva Área
    </button>
</div>


    <!-- TABLA -->
    <div class="card shadow-sm">
        <div class="card-body p-0">

            <table class="table table-bordered table-hover align-middle">
    <thead class="table-primary">
        <tr>
            <th>ID</th>
            <th>Área</th>
            <th class="text-center">Acciones</th>
        </tr>
    </thead>


                <tbody>
                    @forelse($areas as $a)
                        <tr>
                            <td>{{ $a->idarea }}</td>
                            <td>{{ $a->descripcion }}</td>
                            <td class="text-center">
    <div class="d-inline-flex align-items-center gap-2">

        <!-- EDITAR -->
        <button class="btn btn-outline-primary btn-sm"
                title="Editar"
                onclick="openEdit({{ $a->idarea }}, '{{ $a->descripcion }}')">
            <i class="bi bi-pencil-square"></i>
        </button>

        <!-- ELIMINAR -->
        <form method="POST"
              action="{{ route('areas.destroy', $a->idarea) }}"
              class="m-0">
            @csrf
            @method('DELETE')
            <button class="btn btn-outline-danger btn-sm"
                    title="Eliminar"
                    onclick="return confirm('¿Eliminar área?')">
                <i class="bi bi-trash"></i>
            </button>
        </form>

    </div>
</td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted py-3">
                                No existen áreas registradas
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
    </div>
</div>

<!-- MODAL -->
<div class="modal fade" id="areaModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

            </div>

            <form method="POST" id="areaForm">
                @csrf
                <input type="hidden" name="_method" id="method">

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <input type="text"
                               class="form-control"
                               name="descripcion"
                               id="descripcion"
                               required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" onclick="closeModal()">
                        Cancelar
                    </button>
                    <button type="submit" class="btn btn-primary btn-sm">
                        Guardar
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const modalElement = document.getElementById('areaModal');
    const modal = new bootstrap.Modal(modalElement);

    const form = document.getElementById('areaForm');
    const method = document.getElementById('method');
    const descripcion = document.getElementById('descripcion');
    const title = document.getElementById('modalTitle');

    window.openCreate = function () {
        title.innerText = 'Nueva Área';
        form.action = "{{ route('areas.store') }}";
        method.value = 'POST';
        descripcion.value = '';
        modal.show();
    }

    window.openEdit = function (id, desc) {
        title.innerText = 'Editar Área';
        form.action = `/modules/areas/${id}`;
        method.value = 'PUT';
        descripcion.value = desc;
        modal.show();
    }

    window.closeModal = function () {
        modal.hide();
    }

});
</script>

@endsection

