<?php

namespace App\Http\Controllers;

use App\Models\Reporte;
use App\Models\Proceso;
use App\Models\Alcaldia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Reporte::with('alcaldia');

        // Si no es admin, filtra solo los reportes del usuario autenticado
        if ($user->role !== 'administrador') {
            $query->where('user_id', $user->id);
        }

        // Filtro por ID del reporte
        if ($request->filled('reporte_id')) {
            $query->where('id', $request->reporte_id);
        }

        // Filtro por alcaldía
        if ($request->filled('alcaldia_id')) {
            $query->where('alcaldia_id', $request->alcaldia_id);
        }

        // Filtro por estatus
        if ($request->filled('estatus')) {
            $query->where('estatus', $request->estatus);
        }

        // Filtro por nombre del solicitante
        if ($request->filled('nombre_solicitante')) {
            $query->where('nombre_solicitante', 'like', '%' . $request->nombre_solicitante . '%');
        }

        // 10 resultados por página
        $reportes = $query->paginate(10);

        $alcaldias = Alcaldia::all();

        // Se pasa la selección actual al paginador
        $reportes->appends($request->all());

        return view('reportes.index', compact('reportes', 'alcaldias'));
    }


    public function create()
    {
        $user = Auth::user(); // Usuario autenticado
        $alcaldias = DB::table('alcaldias')->get();
        return view('reportes.create', compact('alcaldias', 'user'));

    }

    public function store(Request $request)// guarda los reportes
    {
        //dd($request->all());

        $data = $request->validate([
            'organismo' => 'required|string',
            'nombre_solicitante' => 'required|string',
            'num_cel' => 'required|numeric',
            'nombre_1ercontacto' => 'nullable|string',
            'num_cel_1ercontacto' => 'nullable|numeric',
            'nombre_2docontacto' => 'nullable|string',
            'num_cel_2docontacto' => 'nullable|numeric',
            'tipo_lugar' => 'required|string',
            'alcaldia_id' => 'required|string',
            'colonia' => 'required|string',
            'codigo_postal' => 'required|string',
            'calle' => 'required|string',
            'num_ext' => 'required|string',
            'num_int' => 'nullable|string',
            'num_tinacos' => 'nullable|numeric',
            'capacidad_tinacos' => 'nullable|numeric',
            'num_cisternas' => 'nullable|numeric',
            'capacidad_cisternas' => 'nullable|string',
            'extraccion' => 'nullable|boolean',
            'lavado' => 'nullable|boolean',
            'llenado' => 'nullable|boolean',
            'descripcion' => 'nullable|string'
        ]);

        $data['organismo'] = $data['organismo'] ?? 'SACMEX';
        
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Debe iniciar sesión para registrar un reporte.');
        }

        // creando reporte
        $user = Auth::user();

        $reporte = new Reporte($request->all());
        $reporte->user_id = $user->id; // capturista actual
        //$reporte->nombre_capturista = $user->nombre;
        $reporte->organismo = 'SACMEX';
        $reporte->extraccion = $request->has('extraccion');
        $reporte->lavado = $request->has('lavado');
        $reporte->llenado = $request->has('llenado');
        $reporte->save();

        
        //creando proceso relacionado
        $tipos = [];

        if ($reporte->extraccion) {
            $tipos[] = 'vaciado'; // suponiendo que "extraccion" se relaciona con 'vaciado'
        }
        if ($reporte->lavado) {
            $tipos[] = 'lavado';
        }
        if ($reporte->llenado) {
            $tipos[] = 'llenado';
        }
        
        foreach ($tipos as $tipo) {
            $proceso = new Proceso();
            $proceso->report_id = $reporte->id;
            $proceso->tipo = $tipo;
            $proceso->user_id = Auth::id();
            $proceso->organismo = $reporte->organismo ?? 'SACMEX';
            $proceso->estado = 'pendiente';
            $proceso->completado = 0;
            $proceso->save();
        }
        // Redirigir a la lista de reportes con un mensaje de éxito
        return view('reportes.show',compact('reporte'));
    }

    public function show(string $id)
    {
        $reporte = DB::table('reportes')
            ->leftJoin('users', 'reportes.user_id', '=', 'users.id')
            ->leftJoin('alcaldias', 'reportes.alcaldia_id', '=', 'alcaldias.id')
            ->leftJoin('colonias', 'reportes.colonia', '=', 'colonias.id')
            ->select(
                'reportes.*',
                'users.name as nombre_capturista',
                'alcaldias.nombre as nombre_alcaldia',
                'colonias.nombre as nombre_colonia'
            )
            ->where('reportes.id', $id)
            ->first(); // retorna un objeto en vez de colección

        return view('reportes.show', compact('id', 'reporte'));
    }

    public function edit(string $id)
    {
        // Obtener las alcaldías para el select
        $alcaldias = DB::table('alcaldias')->get();
         $reporte = DB::table('reportes')
         ->leftJoin('users', 'reportes.user_id', '=', 'users.id')
        ->select('reportes.*', 'users.name as nombre_capturista')
        ->where('reportes.id', $id)
         ->first();

        // Obtener colonias para la alcaldía guardada en el reporte
         $colonias = DB::table('colonias')->where('alcaldia_id', $reporte->alcaldia_id)->get();

        return view('reportes.edit', compact('reporte', 'alcaldias', 'colonias'));
    }

    public function update(Request $request, $id)
    {
        // Validar los campos que quieres actualizar (opcional pero recomendado)
        $validated = $request->validate([
            'nombre_solicitante' => 'required|string|max:255',
            'num_cel' => 'required|string|max:20',
            'nombre_1ercontacto' => 'nullable|string|max:255',
            'num_cel_1ercontacto' => 'nullable|string|max:20',
            'nombre_2docontacto' => 'nullable|string|max:255',
            'num_cel_2docontacto' => 'nullable|string|max:20',
            'tipo_lugar' => 'required|string|in:casa,condominio,edificio,escuela',
            'alcaldia_id' => 'required',
            'colonia' => 'nullable|string|max:255',
            'codigo_postal' => 'required|string|max:10',
            'calle' => 'required|string|max:255',
            'num_ext' => 'required|string|max:255',
            'num_int' => 'nullable|string|max:255',
            'extraccion' => 'sometimes|boolean',
            'lavado' => 'sometimes|boolean',
            'llenado' => 'sometimes|boolean',
            'num_tinacos' => 'nullable|integer',
            'capacidad_tinacos' => 'nullable|integer',
            'num_cisternas' => 'nullable|integer',
            'capacidad_cisternas' => 'nullable|integer',
            'descripcion' => 'nullable|string',
        ]);

        // Para checkbox, si no vienen, hay que establecer valor por defecto (0)
        $extraccion = $request->has('extraccion') ? 1 : 0;
        $lavado = $request->has('lavado') ? 1 : 0;
        $llenado = $request->has('llenado') ? 1 : 0;

        $alcaldias = DB::table('alcaldias')->get();
        DB::table('reportes')->where('id', $id)->update([
            'nombre_solicitante' => $request->input('nombre_solicitante'),
            'num_cel' => $request->input('num_cel'),
            'nombre_1ercontacto' => $request->input('nombre_1ercontacto'),
            'num_cel_1ercontacto' => $request->input('num_cel_1ercontacto'),
            'nombre_2docontacto' => $request->input('nombre_2docontacto'),
            'num_cel_2docontacto' => $request->input('num_cel_2docontacto'),
            'tipo_lugar' => $request->input('tipo_lugar'),
            'alcaldia_id' => $request->input('alcaldia_id'),
            'colonia' => $request->input('colonia'),
            'codigo_postal' => $request->input('codigo_postal'),
            'calle' => $request->input('calle'),
            'num_ext' => $request->input('num_ext'),
            'num_int' => $request->input('num_int'),
            'extraccion' => $extraccion,
            'lavado' => $lavado,
            'llenado' => $llenado,
            'num_tinacos' => $request->input('num_tinacos'),
            'capacidad_tinacos' => $request->input('capacidad_tinacos'),
            'num_cisternas' => $request->input('num_cisternas'),
            'capacidad_cisternas' => $request->input('capacidad_cisternas'),
            'descripcion' => $request->input('descripcion'),
            'updated_at' => now(),
        ]);

        return redirect()->route('reportes.index')->with('success', 'Reporte actualizado correctamente.');
    }


    public function destroy(string $id)
    {
         $reporte = DB::table('reportes')
         ->where('id', '=', $id)->delete();
         return redirect()->route('reportes.index')->with('success', 'Reporte eliminado!');
    }

    public function colonias($alcaldia_id)
    {
        $colonias = DB::table('colonias')
            ->where('alcaldia_id', $alcaldia_id)
            ->select('id', 'nombre', 'codigo_postal')
            ->get();

        return response()->json($colonias);
    }

    public function porAlcaldia($id)
    {
        $alcaldia = Alcaldia::findOrFail($id);
        $reportes = Reporte::where('alcaldia_id', $id)->paginate(10); 
        return view('reportes.por-alcaldia', compact('reportes', 'alcaldia'));
    }
    
}

