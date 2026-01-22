<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $kpis = DB::select('EXEC sp_dashboard_kpis')[0];
        $porEstado = DB::select('EXEC sp_dashboard_proyectos_por_estado');
        $ultimos = DB::select('EXEC sp_dashboard_ultimos_proyectos');

        return view('dashboard.index', compact(
            'kpis',
            'porEstado',
            'ultimos'
        ));
    }
}
