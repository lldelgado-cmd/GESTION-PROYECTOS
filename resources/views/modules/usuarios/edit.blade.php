@extends('layouts.app')

@section('content')
<h1>✏️ Editar Usuario</h1>

<form method="POST" action="{{ route('usuarios.update', $usuario->idusuario) }}">
    @csrf
    @method('PUT')

    <input name="nombre" value="{{ $usuario->nombre }}"><br>
    <input name="correo" value="{{ $usuario->correo }}"><br>

    <select name="idrol">
        @foreach($roles as $r)
            <option value="{{ $r->idrol }}"
                {{ $usuario->idrol == $r->idrol ? 'selected' : '' }}>
                {{ $r->descripcion }}
            </option>
        @endforeach
    </select><br>

    <input type="password" name="password" placeholder="Nueva contraseña (opcional)"><br>

    <button>Guardar</button>
</form>
@endsection
