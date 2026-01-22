@extends('layouts.app')

@section('content')
<h4>Nuevo Proyecto</h4>

<form method="POST" action="{{ route('proyectos.store') }}">
@csrf

<div class="row">
    <div class="col-md-6 mb-2">
        <label>Descripción</label>
        <input name="descripcion" class="form-control" required>
    </div>

    <div class="col-md-3 mb-2">
        <label>Líder (idusuario)</label>
        <input name="idusuario" class="form-control">
    </div>

    <div class="col-md-3 mb-2">
        <label>Estado</label>
        <input name="idestado" class="form-control">
    </div>

    <div class="col-md-3 mb-2">
        <label>Estrategia</label>
        <input name="idcategoria" class="form-control">
    </div>

    <div class="col-md-3 mb-2">
        <label>Área</label>
        <input name="idarea" class="form-control">
    </div>

    <div class="col-md-3 mb-2">
        <label>Cadena</label>
        <input name="idcadena" class="form-control">
    </div>

    <div class="col-md-3 mb-2">
        <label>Sponsor</label>
        <input name="idsponsor" class="form-control">
    </div>

    <div class="col-md-3 mb-2">
        <label>Prioridad</label>
        <input name="prioridad" class="form-control">
    </div>

    <div class="col-md-3 mb-2">
        <label>Capex</label>
        <input name="capex" class="form-control">
    </div>

    <div class="col-md-3 mb-2">
        <label>Opex</label>
        <input name="opex" class="form-control">
    </div>
</div>

<button class="btn btn-success mt-3">Guardar</button>
<a href="{{ route('proyectos.index') }}" class="btn btn-secondary mt-3">
    Regresar
</a>

</form>
@endsection
