<?php

namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoriaController extends Controller
{
    public function index()
    {
        // LISTAR
        $categorias = DB::select(
            'EXEC sp_categorias_crud @accion = ?',
            ['LISTAR']
        );

        return view('modules.categorias.index', compact('categorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'descripcion' => 'required|max:150'
        ]);

        $result = DB::select(
            'EXEC sp_categorias_crud @accion = ?, @descripcion = ?',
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
            'descripcion' => 'required|max:150'
        ]);

        $result = DB::select(
            'EXEC sp_categorias_crud @accion = ?, @idcategoria = ?, @descripcion = ?',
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
            'EXEC sp_categorias_crud @accion = ?, @idcategoria = ?',
            ['ELIMINAR', $id]
        );

        return redirect()->back()->with('success', $result[0]->message);
    }
}
