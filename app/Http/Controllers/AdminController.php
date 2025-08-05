<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        //nombres o ids de alcaldías
        $alcaldias = DB::table('alcaldias')->pluck('nombre', 'id'); // pluck(nombre, id)

        $reportes = DB::table('procesos') 
            ->join('reportes', 'procesos.report_id', '=', 'reportes.id')
            ->join('alcaldias', 'reportes.alcaldia_id', '=', 'alcaldias.id')
            ->select(
                'alcaldias.nombre as alcaldia',
                DB::raw('count(*) as total'),
                DB::raw("SUM(CASE WHEN procesos.estado = 'completado' THEN 1 ELSE 0 END) as completados"),
                DB::raw("SUM(CASE WHEN procesos.estado = 'pendiente' THEN 1 ELSE 0 END) as pendientes"),
                DB::raw("SUM(CASE WHEN procesos.estado = 'en_proceso' THEN 1 ELSE 0 END) as en_proceso"),
                DB::raw("SUM(CASE WHEN procesos.estado = 'incompleto' THEN 1 ELSE 0 END) as incompletos")
            )
            ->groupBy('alcaldias.nombre')
            ->get();

        // Mapear para que todos los alcaldias aparezcan aunque no tengan procesos
        $procesosPorAlcaldia = collect($alcaldias)->map(function ($nombre, $id) use ($reportes) {
            $datos = $reportes->firstWhere('alcaldia', $nombre);
            return (object) [
                'id_alcaldia' => $id,
                'alcaldia' => $nombre,
                'total' => $datos->total ?? 0,
                'completados' => $datos->completados ?? 0,
                'pendientes' => $datos->pendientes ?? 0,
                'en_proceso' => $datos->en_proceso ?? 0,
                'incompletos' => $datos->incompletos ?? 0,
            ];
        });

        return view('auth.home-admin', compact('procesosPorAlcaldia'));
    }

}
