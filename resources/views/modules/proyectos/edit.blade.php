@extends('layouts.app')

@section('content')
<h4>Editar Proyecto</h4>

<form method="POST" action="{{ route('proyectos.update',$proyecto->idproyecto) }}">
@csrf
@method('PUT')

<div class="row">
    <div class="col-md-6 mb-2">
        <label>Descripción</label>
        <input name="descripcion" class="form-control"
               value="{{ $proyecto->descripcion }}">
    </div>

    <div class="col-md-3 mb-2">
        <label>Fecha Inicio</label>
        <input type="date" name="fechaini" class="form-control"
               value="{{ $proyecto->fechaini }}">
    </div>

    <div class="col-md-3 mb-2">
        <label>Fecha Fin</label>
        <input type="date" name="fechafin" class="form-control"
               value="{{ $proyecto->fechafin }}">
    </div>

    <div class="col-md-3 mb-2">
        <label>Prioridad</label>
        <input name="prioridad" class="form-control"
               value="{{ $proyecto->prioridad }}">
    </div>

    <div class="col-md-3 mb-2">
        <label>Capex</label>
        <input name="capex" class="form-control"
               value="{{ $proyecto->capex }}">
    </div>

    <div class="col-md-3 mb-2">
        <label>Opex</label>
        <input name="opex" class="form-control"
               value="{{ $proyecto->opex }}">
    </div>

    <div class="col-md-6 mb-2">
        <label>Observación Presupuesto</label>
        <textarea name="observacion" class="form-control">
            {{ $proyecto->observacion }}
        </textarea>
    </div>
</div>

<button class="btn btn-success mt-3">Actualizar</button>
<a href="{{ route('proyectos.index') }}" class="btn btn-secondary mt-3">
    Regresar
</a>
</form>
@endsection
