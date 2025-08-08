<?php

namespace App\Http\Controllers;
use App\Models\Reporte;
use App\Models\Proceso;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ExtractorController extends Controller
{
    // Método para marcar extracción realizada
    public function marcarExtraccion($id) {
        $proceso = Proceso::findOrFail($id);

        if ($proceso->asignado_a !== Auth::id() || $proceso->tipo !== 'vaciado') {
            return back()->with('error', 'No tienes permiso para marcar este proceso.');
        }

        $proceso->update([
            'completado' => 1,
            'fecha_hora_finalizacion' => Carbon::now(),
            'completado_por' => Auth::id(),
            'estado' => 'completado'
        ]);

        return back()->with('success', 'Proceso de extracción marcado como completado.');
    }
}