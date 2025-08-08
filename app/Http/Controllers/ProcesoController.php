<?php

namespace App\Http\Controllers;
use App\Models\Proceso;
use App\Models\Reporte;
use App\Models\User;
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

        // Crear el proceso
        Proceso::create([
            'report_id'            => $reporteId,
            'asignado_a'           => $usuarioId,
            'tipo'                 => $tipo,
            'estado'               => 'pendiente',
            'fecha_hora_asignacion'=> now(),
            'completado_por'       => null, // Se llena cuando se completa
        ]);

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
    public function show(string $id)
    {
        //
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
