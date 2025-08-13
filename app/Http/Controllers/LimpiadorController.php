<?php

namespace App\Http\Controllers;
use App\Models\Reporte;
use App\Models\Proceso;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class LimpiadorController extends Controller
{
    // Método para marcar extracción realizada
    public function marcarLimpieza($id) {
        $proceso = Proceso::findOrFail($id);

        if ($proceso->asignado_a !== Auth::id() || $proceso->tipo !== 'lavado') {
            return back()->with('error', 'No tienes permiso para marcar este proceso.');
        }

        $proceso->update([
            'completado' => 1,
            'fecha_hora_finalizacion' => Carbon::now(),
            'completado_por' => Auth::id(),
            'estado' => 'completado'
        ]);

        // Actualiza el estatus general en reporte
        $proceso->reporte->actualizarEstatus();

        return back()->with('success', 'Proceso de lavado marcado como completado.');
    }
}