@extends('layouts.app')

@section('content')
<h1>➕ Crear Usuario</h1>

@if ($errors->any())
    <div style="color:red; margin-bottom:10px;">
        {{ $errors->first() }}
    </div>
@endif

<form method="POST" action="{{ route('usuarios.store') }}" style="max-width:400px;">
    @csrf

    <div style="margin-bottom:10px;">
        <label>Nombre</label>
        <input type="text" name="nombre" value="{{ old('nombre') }}" required
               style="width:100%;padding:8px;">
    </div>

    <div style="margin-bottom:10px;">
        <label>Correo</label>
        <input type="email" name="correo" value="{{ old('correo') }}" required
               style="width:100%;padding:8px;">
    </div>

    <div style="margin-bottom:10px;">
        <label>Contraseña</label>
        <input type="password" name="password" required
               style="width:100%;padding:8px;">
    </div>

    <div style="margin-bottom:10px;">
        <label>Rol</label>
        <select name="idrol" required style="width:100%;padding:8px;">
            @foreach($roles as $rol)
                <option value="{{ $rol->idrol }}">
                    {{ $rol->descripcion }}
                </option>
            @endforeach
        </select>
    </div>

    <button type="submit"
            style="padding:10px 15px;
                   background:#16a34a;
                   color:white;
                   border:none;
                   border-radius:6px;">
        💾 Guardar
    </button>

    <a href="{{ route('usuarios.index') }}"
       style="margin-left:10px;">
        Cancelar
    </a>
</form>
@endsection
