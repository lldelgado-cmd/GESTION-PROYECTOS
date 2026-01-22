<?php

namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = DB::select("EXEC sp_usuarios_crud 'LISTAR'");
        return view('modules.usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        $roles = DB::select("SELECT idrol, descripcion FROM Roles");
        return view('modules.usuarios.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'correo' => 'required|email',
            'password' => 'required|min:6',
            'idrol' => 'required'
        ]);

        $res = DB::select(
            "EXEC sp_usuarios_crud 'CREAR', NULL, ?, ?, ?, ?",
            [
                $request->nombre,
                $request->correo,
                Hash::make($request->password),
                $request->idrol
            ]
        );

        return redirect()->route('usuarios.index')
            ->with('success', $res[0]->message);
    }

    public function edit($id)
    {
        $usuario = DB::select(
            "EXEC sp_usuarios_crud 'OBTENER', ?",
            [$id]
        )[0];

        $roles = DB::select("SELECT idrol, descripcion FROM Roles");

        return view('modules.usuarios.edit', compact('usuario', 'roles'));
    }

    public function update(Request $request, $id)
    {
        $res = DB::select(
            "EXEC sp_usuarios_crud 'ACTUALIZAR', ?, ?, ?, ?, ?",
            [
                $id,
                $request->nombre,
                $request->correo,
                $request->password ? Hash::make($request->password) : null,
                $request->idrol
            ]
        );

        return redirect()->route('usuarios.index')
            ->with('success', $res[0]->message);
    }

    public function destroy($id)
    {
        DB::select(
            "EXEC sp_usuarios_crud 'ELIMINAR', ?",
            [$id]
        );

        return redirect()->route('usuarios.index')
            ->with('success', 'Usuario eliminado');
    }
}
