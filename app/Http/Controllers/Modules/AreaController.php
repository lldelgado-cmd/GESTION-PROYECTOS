<?php

namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AreaController extends Controller
{
    public function index()
    {
        $areas = DB::select(
            'EXEC sp_areas_crud @accion = ?',
            ['LISTAR']
        );

        return view('modules.areas.index', compact('areas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'descripcion' => 'required|max:150'
        ]);

        $result = DB::select(
            'EXEC sp_areas_crud @accion = ?, @descripcion = ?',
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
            'EXEC sp_areas_crud @accion = ?, @idarea = ?, @descripcion = ?',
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
        'EXEC sp_areas_crud @accion = ?, @idarea = ?',
        ['ELIMINAR', $id]
    );

    return redirect()->back()->with(
        $result[0]->success ? 'success' : 'error',
        $result[0]->message
    );
}
}
