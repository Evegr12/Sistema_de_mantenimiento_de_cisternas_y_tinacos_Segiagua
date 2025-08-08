<?php

namespace App\Http\Controllers;
use App\Models\Reporte;
use App\Models\Proceso;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class HomeController extends Controller
{
    public function index(){
        $user = \Illuminate\Support\Facades\Auth::user();

        if ($user->role === 'capturista') {
            // Solo traer los reportes creados por este usuario
            $ultimosReportes = Reporte::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

            return view('auth.home-capturista', compact('ultimosReportes'));
        }

        if($user->role === 'extractor'){
            return view('auth.home-extractor');
        }

        if($user->role === 'limpiador'){
            return view('auth.home-limpiador');
        }
        if($user->role === 'llenador'){
            return view('auth.home-llenador');
        }

        if ($user->role === 'administrador') {
            return view('auth.home-admin');
        }
            
    }

    public function homeExtractor()
    {
        $user = Auth::user();

        $procesos = Proceso::select(
                'procesos.*',
                'reportes.nombre_solicitante',
                'alcaldias.nombre as alcaldia_nombre',
                'colonias.nombre as colonia_nombre'
            )
            ->join('reportes', 'procesos.report_id', '=', 'reportes.id')
            ->join('alcaldias', 'reportes.alcaldia_id', '=', 'alcaldias.id')
            ->join('colonias', 'reportes.colonia', '=', 'colonias.id')
            ->where('procesos.tipo', 'vaciado')
            ->where('procesos.user_id', $user->id)
            ->orderBy('procesos.fecha_hora_asignacion', 'desc')
            ->paginate(10);

        return view('auth.home-extractor', compact('procesos'));
    }


}
