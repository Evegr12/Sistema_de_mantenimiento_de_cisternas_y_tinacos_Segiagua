<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $alcaldias = DB::table('alcaldias')->pluck('nombre', 'id');

        // Obtener conteo total de reportes por alcaldía
        $totalReportes = DB::table('reportes')
            ->select('alcaldia_id', DB::raw('count(*) as total'))
            ->groupBy('alcaldia_id')
            ->get()
            ->keyBy('alcaldia_id');

        // Obtener conteo de reportes con procesos completados
        $reportesCompletados = DB::table('reportes')
            ->join('procesos', 'reportes.id', '=', 'procesos.report_id')
            ->where('reportes.estatus', 'completado')
            ->select('reportes.alcaldia_id', DB::raw('count(distinct reportes.id) as total'))
            ->groupBy('reportes.alcaldia_id')
            ->get()
            ->keyBy('alcaldia_id');

        // Repetir para otros estados
        $reportesPendientes = DB::table('reportes')
            ->join('procesos', 'reportes.id', '=', 'procesos.report_id')
            ->where('reportes.estatus', 'pendiente')
            ->select('reportes.alcaldia_id', DB::raw('count(distinct reportes.id) as total'))
            ->groupBy('reportes.alcaldia_id')
            ->get()
            ->keyBy('alcaldia_id');

        $reportesEnProceso = DB::table('reportes')
            ->join('procesos', 'reportes.id', '=', 'procesos.report_id')
            ->where('reportes.estatus', 'en_proceso')
            ->select('reportes.alcaldia_id', DB::raw('count(distinct reportes.id) as total'))
            ->groupBy('reportes.alcaldia_id')
            ->get()
            ->keyBy('alcaldia_id');

        $reportesIncompletos = DB::table('reportes')
            ->join('procesos', 'reportes.id', '=', 'procesos.report_id')
            ->where('reportes.estatus', 'incompleto')
            ->select('reportes.alcaldia_id', DB::raw('count(distinct reportes.id) as total'))
            ->groupBy('reportes.alcaldia_id')
            ->get()
            ->keyBy('alcaldia_id');

        // Mapear para mostrar todo junto
        $datos = collect($alcaldias)->map(function ($nombre, $id) use (
            $totalReportes, $reportesCompletados, $reportesPendientes, $reportesEnProceso, $reportesIncompletos
        ) {
            return (object)[
                'id_alcaldia' => $id,
                'alcaldia' => $nombre,
                'total' => $totalReportes->has($id) ? $totalReportes[$id]->total : 0,
                'completados' => $reportesCompletados->has($id) ? $reportesCompletados[$id]->total : 0,
                'pendientes' => $reportesPendientes->has($id) ? $reportesPendientes[$id]->total : 0,
                'en_proceso' => $reportesEnProceso->has($id) ? $reportesEnProceso[$id]->total : 0,
                'incompletos' => $reportesIncompletos->has($id) ? $reportesIncompletos[$id]->total : 0,
            ];
        });

        return view('auth.home-admin', ['procesosPorAlcaldia' => $datos]);
    }

}
