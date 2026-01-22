<?php

namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class TareaController extends Controller
{
    public function destroy($id)
    {
        DB::statement(
            'EXEC sp_tareas_crud @accion = ?, @idtarea = ?',
            ['DELETE', $id]
        );

        return back()->with('success', 'Tarea eliminada correctamente');
    }
    public function store(Request $request)
    {
        Tarea::create([
            'idfase'     => $request->idfase,
            'tareapadre' => null,
            'tarea'      => $request->tarea,
            'estado'     => 'Pendiente'
        ]);

        return back()->with('success', 'Tarea creada correctamente');
    }
    

}

