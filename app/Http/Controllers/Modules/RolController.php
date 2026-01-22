<?php

namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RolController extends Controller
{
    public function index()
    {
        $roles = DB::select(
            'EXEC sp_roles_crud @accion = ?',
            ['LISTAR']
        );

        return view('modules.roles.index', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'descripcion' => 'required|max:100'
        ]);

        $result = DB::select(
            'EXEC sp_roles_crud @accion = ?, @descripcion = ?',
            ['CREAR', $request->descripcion]
        );

        return redirect()->back()->with(
            $result[0]->success ? 'success' : 'error',
            $result[0]->message
        );
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'descripcion' => 'required|max:100'
        ]);

        $result = DB::select(
            'EXEC sp_roles_crud @accion = ?, @idrol = ?, @descripcion = ?',
            ['ACTUALIZAR', $id, $request->descripcion]
        );

        return redirect()->back()->with(
            $result[0]->success ? 'success' : 'error',
            $result[0]->message
        );
    }

    public function destroy($id)
    {
        $result = DB::select(
            'EXEC sp_roles_crud @accion = ?, @idrol = ?',
            ['ELIMINAR', $id]
        );

        return redirect()->back()->with(
            $result[0]->success ? 'success' : 'error',
            $result[0]->message
        );
    }
}
