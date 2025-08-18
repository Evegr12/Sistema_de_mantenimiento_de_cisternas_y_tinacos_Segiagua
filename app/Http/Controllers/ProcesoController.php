<?php

namespace App\Http\Controllers;
//use Illuminate\Container\Attributes\Auth;
use Illuminate\Support\Facades\Auth;
use App\Models\Proceso;
use App\Models\Reporte;
use App\Models\User;
use Illuminate\Foundation\Auth\User as AuthUser;
use Illuminate\Http\Request;

class ProcesoController extends Controller
{

    public function formularioAsignar(Reporte $reporte)
    {
        $reporte->load('procesos.usuario');
        $reporte = Reporte::with('procesos.usuario')->findOrFail($reporte->id);
        $extractores = User::where('role', 'extractor')->get();
        $lavadores = User::where('role', 'limpiador')->get();
        $llenadores = User::where('role', 'llenador')->get();

         // Carga procesos actuales para este reporte
        $procesos = $reporte->procesos->keyBy('tipo');
        return view('procesos.asignar', compact('reporte', 'extractores', 'lavadores', 'llenadores'));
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

        // Validar orden del flujo de procesos
        if ($tipo === 'lavado') {
            $vaciado = Proceso::where('report_id', $reporteId)
                ->where('tipo', 'vaciado')
                ->where('estado', 'completado')
                ->first();

            if (!$vaciado) {
                return back()->withErrors(['error' => 'Debe finalizar el vaciado antes de asignar el lavado.']);
            }
        }

        if ($tipo === 'llenado') {
            $lavado = Proceso::where('report_id', $reporteId)
                ->where('tipo', 'lavado')
                ->where('estado', 'completado')
                ->first();

            if (!$lavado) {
                return back()->withErrors(['error' => 'Debe finalizar el lavado antes de asignar el llenado.']);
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
    public function destroy(string $id)
    {
        //
    }

    
}
