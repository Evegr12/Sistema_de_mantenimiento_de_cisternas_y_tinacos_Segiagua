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
        $extractores = User::where('role', 'extractor')->get();
        $limpiadores = User::where('role', 'limpiador')->get();
        $llenadores = User::where('role', 'llenador')->get();

        return view('procesos.asignar', compact('reporte', 'extractores', 'limpiadores', 'llenadores'));
    }

    public function asignar(Request $request){
        $request->validate([
            'report_id' => 'required|exists:reportes,id',
            'user_id' => 'required|exists:users,id',
            'tipo' => 'required|in:vaciado,lavado,llenado',
        ]);

        $reporteId = $request->report_id;
        $tipo = $request->tipo; 
        $usuarioId = $request->user_id;

        // Validar que el usuario tenga el rol correcto según el tipo de proceso
        $usuario = User::findOrFail($usuarioId);
        if (
            ($tipo == 'vaciado' && $usuario->role != 'extractor') ||
            ($tipo == 'lavado' && $usuario->role != 'limpiador') ||
            ($tipo == 'llenado' && $usuario->role != 'llenador')
        ) {
            return back()->withErrors(['error' => 'El usuario no tiene el rol adecuado para este proceso.']);
        }

        // Validar orden del flujo
        if ($tipo == 'lavado') {
            $vaciado = Proceso::where('report_id', $reporteId)
                ->where('tipo', 'vaciado')
                ->first();

            if (!$vaciado || $vaciado->estado != 'finalizado') {
                return back()->withErrors(['error' => 'Debe finalizar el vaciado antes de asignar el lavado.']);
            }
        }

        if ($tipo == 'llenado') {
            $lavado = Proceso::where('report_id', $reporteId)
                ->where('tipo', 'lavado')
                ->first();

            if (!$lavado || $lavado->estado != 'finalizado') {
                return back()->withErrors(['error' => 'Debe finalizar el lavado antes de asignar el llenado.']);
            }
        }

        // Crear el proceso
        Proceso::create([
            'report_id' => $reporteId,
            'user_id' => $usuarioId,
            'tipo' => $tipo,
            'estado' => 'pendiente',
            'fecha_hora_asignacion' => now()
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
