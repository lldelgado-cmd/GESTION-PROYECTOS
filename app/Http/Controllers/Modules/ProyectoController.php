<?php

namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

class ProyectoController extends Controller
{
    /* =======================
     * LISTADO DE PROYECTOS
     * ======================= */
   public function index()
    {
        // Ejecutar el SP
        $proyectosRaw = DB::select('EXEC sp_proyectos_crud ?', ['LISTAR']);

        // Convertir a Collection y mapear para que Blade acceda correctamente
        $proyectos = collect($proyectosRaw)->map(function($p) {
            return (object) [
                'idproyecto' => $p->idproyecto,
                'descripcion' => $p->descripcion,
                'prioridad' => $p->prioridad, // Aquí ya es texto
                'estrategia' => $p->estrategia,
                'area' => $p->area,
                'cadena' => $p->cadena,
                'lider' => $p->lider,
                'sponsor' => $p->sponsor,
                'presupuesto' => $p->presupuesto,
            ];
        });

        // Retornar a la vista
        return view('modules.proyectos.index', compact('proyectos'));
    }


    /* =======================
     * FORM CREAR
     * ======================= */
    public function create()
    {
        return view('modules.proyectos.create');
    }

    /* =======================
     * GUARDAR PROYECTO
     * ======================= */
    public function store(Request $request)
    {
        DB::statement(
            'EXEC sp_proyectos_crud ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?',
            [
                'CREAR',
                null,
                $request->descripcion,
                $request->idusuario,
                $request->idestado,
                null,
                null,
                null,
                null,
                $request->idcategoria,
                $request->idarea,
                $request->idcadena,
                $request->idsponsor,
                $request->prioridad,
                $request->capex,
                $request->opex,
                $request->montoEjecutado,
                $request->observacion
            ]
        );

        return redirect()->route('proyectos.index')
            ->with('success', 'Proyecto creado correctamente');
    }

    /* =======================
     * DASHBOARD DEL PROYECTO
     * ======================= */
    public function show($id)
    {
        /* ---------- PROYECTO ---------- */
        $proyecto = DB::selectOne(
            'EXEC sp_proyectos_crud ?,?',
            ['OBTENER', $id]
        );

        if (!$proyecto) {
            return redirect()
                ->route('proyectos.index')
                ->with('error', 'Proyecto no encontrado');
        }

        /* ---------- SOLO TAREAS EN CRONOGRAMA ---------- */
        $tareas = collect(DB::select(
            'EXEC sp_tareas_crud @accion = ?, @idproyecto = ?',
            ['LISTAR', $id]
        ))->filter(function ($t) {
            return !is_null($t->fechainiprevista)
                && !is_null($t->fechafinprevista);
        });

        return view(
            'modules.proyectos.show',
            compact('proyecto', 'tareas')
        );
    }

    /* =======================
     * EDITAR PROYECTO
     * ======================= */
    public function edit($id)
    {
        $proyecto = DB::selectOne(
            'EXEC sp_proyectos_crud ?,?',
            ['OBTENER', $id]
        );

        return view('modules.proyectos.edit', compact('proyecto'));
    }

    /* =======================
     * ACTUALIZAR PROYECTO
     * ======================= */
    public function update(Request $request, $id)
    {
        DB::statement(
            'EXEC sp_proyectos_crud ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?',
            [
                'ACTUALIZAR',
                $id,
                $request->descripcion,
                $request->idusuario,
                $request->idestado,
                $request->fechaini,
                $request->fechafin,
                $request->fechainiPrevista,
                $request->fechafinPrevista,
                $request->idcategoria,
                $request->idarea,
                $request->idcadena,
                $request->idsponsor,
                $request->prioridad,
                $request->capex,
                $request->opex,
                $request->montoEjecutado,
                $request->observacion
            ]
        );

        return redirect()->route('proyectos.index')
            ->with('success', 'Proyecto actualizado correctamente');
    }

    /* =======================
     * ELIMINAR PROYECTO
     * ======================= */
    public function destroy($id)
    {
        DB::statement(
            'EXEC sp_proyectos_crud ?,?',
            ['ELIMINAR', $id]
        );

        return redirect()->route('proyectos.index')
            ->with('success', 'Proyecto eliminado correctamente');
    }

    /* =======================
     * CRONOGRAMA DEL PROYECTO
     * ======================= */
    public function cronograma($id)
    {
        /* ---------- PROYECTO ---------- */
        $proyecto = DB::selectOne(
            'SELECT * FROM Proyectos WHERE idproyecto = ?',
            [$id]
        );

        if (!$proyecto) {
            return redirect()
                ->route('proyectos.index')
                ->with('error', 'Proyecto no encontrado');
        }

        /* ---------- FASES ---------- */
        $fases = collect(DB::select(
            'EXEC sp_proyectos_crud ?',
            ['LISTAR_FASES']
        ));

        /* ---------- TODAS LAS TAREAS ---------- */
        $tareas = collect(DB::select(
            'EXEC sp_tareas_crud @accion = ?, @idproyecto = ?',
            ['LISTAR', $id]
        ));
        //DD($tareas);

        return view(
            'modules.proyectos.cronograma',
            compact('proyecto', 'fases', 'tareas')
        );
    }
}
