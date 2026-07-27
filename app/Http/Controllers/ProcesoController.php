<?php

namespace App\Http\Controllers;
//use Illuminate\Container\Attributes\Auth;
use Illuminate\Support\Facades\Auth;
use App\Models\Proceso;
use App\Models\Reporte;
use App\Models\User;
use Illuminate\Foundation\Auth\User as AuthUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProcesoController extends Controller
{

    public function formularioAsignar(Reporte $reporte, Request $request)
    {
        $reporte->load('procesos.usuario');
        $reporte = Reporte::with('procesos.usuario')->findOrFail($reporte->id);
        $extractores = User::where('role', 'extractor')->get();
        $lavadores = User::where('role', 'limpiador')->get();
        $llenadores = User::where('role', 'llenador')->get();

         // Carga procesos actuales para este reporte
        $procesos = $reporte->procesos->keyBy('tipo');
        $rol = Auth::user()->rol; // o el campo real en tu modelo User
         $backParam = $request->input('back', 'index'); // index por defecto

        // decidir a dónde regresar
        if ($backParam === 'porAlcaldia' && $request->filled('alcaldia_id')) {
            $back = route('reportes.porAlcaldia', ['id' => $request->alcaldia_id]);
        } else {
            $back = route('reportes.index');
        }
        return view('procesos.asignar', compact('reporte', 'extractores', 'lavadores', 'llenadores', 'back'));
    }

    public function asignar(Request $request)
    {
        $request->validate([
            'report_id'  => 'required|exists:reportes,id',
            'asignado_a' => 'required|exists:users,id',
            'tipo'       => 'required|in:vaciado,lavado,llenado',
        ]);

        $reporteId = $request->report_id;
        $tipo = $request->tipo;
        $usuarioId = $request->asignado_a;

        // Validar que el usuario tenga el rol correcto según el tipo de proceso
        $usuario = User::findOrFail($usuarioId);
        $rolesPermitidos = [
            'vaciado' => 'extractor',
            'lavado'  => 'limpiador',
            'llenado' => 'llenador',
        ];

        if (!isset($rolesPermitidos[$tipo]) || $usuario->role !== $rolesPermitidos[$tipo]) {
            return back()->withErrors(['error' => 'El usuario no tiene el rol adecuado para este proceso.']);
        }

        if ($tipo === 'lavado') {
            // Verificar si el reporte requiere vaciado
            $reporte = Reporte::findOrFail($reporteId);
            if ($reporte->extraccion) { // si requiere vaciado
                $vaciado = Proceso::where('report_id', $reporteId)
                    ->where('tipo', 'vaciado')
                    ->where('estado', 'completado')
                    ->first();

                if (!$vaciado) {
                    return back()->withErrors(['error' => 'Debe finalizar el vaciado antes de asignar el lavado.']);
                }
            }
        }


        if ($tipo === 'llenado') {
            // Verificar si el reporte requiere lavado
            $reporte = Reporte::findOrFail($reporteId);
            if ($reporte->lavado) { // si requiere lavado
                $lavado = Proceso::where('report_id', $reporteId)
                    ->where('tipo', 'lavado')
                    ->where('estado', 'completado')
                    ->first();

                if (!$lavado) {
                    return back()->withErrors(['error' => 'Debe finalizar el lavado antes de asignar el llenado.']);
                }
            }
        }
        

        // Buscar si ya existe un proceso de este tipo para este reporte
        $proceso = Proceso::where('report_id', $reporteId)
            ->where('tipo', $tipo)
            ->first();

        if ($proceso) {
            // Actualizar proceso existente
            $proceso->update([
                'asignado_a' => $usuarioId,
                'estado' => 'en_proceso',
                'fecha_hora_asignacion' => now(),
                'completado_por' => null,
            ]);
        } else {
            // Crear nuevo proceso si no existe
            $proceso = Proceso::create([
                'report_id' => $reporteId,
                'asignado_a' => $usuarioId,
                'tipo' => $tipo,
                'estado' => 'en_proceso',
                'fecha_hora_asignacion' => now(),
                'completado_por' => null,
            ]);
        }

        // Actualizar estatus general del reporte
        $reporte = $proceso->reporte;  
        $reporte->actualizarEstatus();

        return redirect()->route('reportes.index')->with('success', 'Proceso asignado correctamente.');
    }




    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show($procesoId)
    {
        $usuario = Auth::user();

        // Determinar el tipo de proceso según el rol
        $tipoProceso = match($usuario->role) {
            'limpiador' => 'lavado',
            'extractor' => 'vaciado',
            'llenador' => 'llenado',
            default => null,
        };

        // Buscar el proceso exacto del usuario loggeado y del tipo correspondiente
        $proceso = Proceso::select(
                'procesos.*',
                'reportes.nombre_solicitante',
                'reportes.calle',
                'reportes.num_ext',
                'reportes.colonia as colonia_id',
                'reportes.alcaldia_id',
                'reportes.codigo_postal',
                'alcaldias.nombre as alcaldia_nombre',
                'colonias.nombre as colonia_nombre'
            )
            ->join('reportes', 'procesos.report_id', '=', 'reportes.id')
            ->leftJoin('alcaldias', 'reportes.alcaldia_id', '=', 'alcaldias.id')
            ->leftJoin('colonias', 'reportes.colonia', '=', 'colonias.id')
            ->where('procesos.id', $procesoId)       // ID del proceso
            ->where('procesos.asignado_a', $usuario->id) // usuario loggeado
            ->where('procesos.tipo', $tipoProceso)    // según rol
            ->firstOrFail();

        // Convertir fechas a Carbon
        if ($proceso->fecha_hora_asignacion) {
            $proceso->fecha_hora_asignacion = \Carbon\Carbon::parse($proceso->fecha_hora_asignacion);
        }
        if ($proceso->fecha_hora_finalizacion) {
            $proceso->fecha_hora_finalizacion = \Carbon\Carbon::parse($proceso->fecha_hora_finalizacion);
        }

        return view('procesos.show', compact('proceso'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function cancelar($id)
    {
        // Buscar el proceso
        $proceso = Proceso::findOrFail($id);

        // Cambiar el estado del proceso
        $proceso->estado = 'cancelado';
        $proceso->save();

        // Buscar el reporte al que pertenece este proceso
        $reporte = Reporte::findOrFail($proceso->report_id);

        // Revisar qué tipo de proceso es y ponerlo en 0
        if ($proceso->tipo == 'vaciado') {
            $reporte->extraccion = 0;
        }
        if ($proceso->tipo == 'lavado') {
            $reporte->lavado = 0;
        }
        if ($proceso->tipo == 'llenado') {
            $reporte->llenado = 0;
        }
        if($proceso->extraccion == 0 && $proceso->lavado == 0 && $proceso->llenado == 0){
            $reporte->estatus = 'cancelado';
        }
        $reporte->save();

        return redirect()->back()->with('success', 'Proceso cancelado!');
    }

    public function reactivar($id)
    {
        $proceso = Proceso::findOrFail($id);

        // Revisar si ya había sido asignado alguna vez
        if ($proceso->asignado_a) {
            $proceso->estado = 'en_proceso';
        } else {
            $proceso->estado = 'pendiente';
        }

        $proceso->save();

        $reporte = $proceso->reporte;

        // Reactivar columna en reportes según el tipo de proceso
        if ($proceso->tipo === 'vaciado') {
            $reporte->extraccion = 1;
        } elseif ($proceso->tipo === 'lavado') {
            $reporte->lavado = 1;
        } elseif ($proceso->tipo === 'llenado') {
            $reporte->llenado = 1;
        }

        // Actualizar el estatus general del reporte
        $reporte->actualizarEstatus();
        $reporte->save();

        return redirect()->back()->with('success', 'Proceso reactivado correctamente.');
    }  
}
