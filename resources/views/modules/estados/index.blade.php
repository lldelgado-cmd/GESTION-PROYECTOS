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
        <h5 class="mb-0 fw-bold">Listado de Estados</h5>

        <button class="btn btn-primary" onclick="openCreate()">
            <i class="bi bi-plus-circle"></i> Nuevo Estado
        </button>
    </div>

    <!-- TABLA -->
    <div class="card shadow-sm">
        <div class="card-body p-0">

            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-primary">
                    <tr>
                        <th>ID</th>
                        <th>Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($estados as $e)
                        <tr>
                            <td>{{ $e->idestado }}</td>
                            <td>{{ $e->descripcion }}</td>
                            <td class="text-center">
                                <div class="d-inline-flex gap-2">

                                    <!-- EDITAR -->
                                    <button class="btn btn-outline-primary btn-sm"
                                            title="Editar"
                                            onclick="openEdit({{ $e->idestado }}, '{{ $e->descripcion }}')">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>

                                    <!-- ELIMINAR -->
                                    <form method="POST"
                                          action="{{ route('estados.destroy', $e->idestado) }}"
                                          class="m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-outline-danger btn-sm"
                                                title="Eliminar"
                                                onclick="return confirm('¿Eliminar estado?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted py-3">
                                No existen estados registrados
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
    </div>
</div>

<!-- MODAL -->
<div class="modal fade" id="estadoModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" id="estadoForm">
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
                    <button type="button"
                            class="btn btn-secondary btn-sm"
                            onclick="closeModal()">
                        Cancelar
                    </button>
                    <button type="submit"
                            class="btn btn-primary btn-sm">
                        Guardar
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const modalElement = document.getElementById('estadoModal');
    const modal = new bootstrap.Modal(modalElement);

    const form = document.getElementById('estadoForm');
    const method = document.getElementById('method');
    const descripcion = document.getElementById('descripcion');
    const title = document.getElementById('modalTitle');

    window.openCreate = function () {
        title.innerText = 'Nuevo Estado';
        form.action = "{{ route('estados.store') }}";
        method.value = 'POST';
        descripcion.value = '';
        modal.show();
    }

    window.openEdit = function (id, desc) {
        title.innerText = 'Editar Estado';
        form.action = `/modules/estados/${id}`;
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
