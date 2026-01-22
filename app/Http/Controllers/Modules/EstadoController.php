<?php

namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EstadoController extends Controller
{
    public function index()
    {
        $estados = DB::select(
            'EXEC sp_estados_crud @accion = ?',
            ['LISTAR']
        );

        return view('modules.estados.index', compact('estados'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'descripcion' => 'required|max:100'
        ]);

        $result = DB::select(
            'EXEC sp_estados_crud @accion = ?, @descripcion = ?',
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
            'EXEC sp_estados_crud @accion = ?, @idestado = ?, @descripcion = ?',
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
            'EXEC sp_estados_crud @accion = ?, @idestado = ?',
            ['ELIMINAR', $id]
        );

        return redirect()->back()->with('success', $result[0]->message);
    }
}
