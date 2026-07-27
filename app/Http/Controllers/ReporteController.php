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

        $query = Reporte::with('alcaldia', 'procesos:id,report_id,tipo,estado');

        // Si no es admin, filtra solo los reportes del usuario autenticado
        if ($user->role !== 'administrador') {
            $query->where('user_id', $user->id);
        }

        // Filtro por ID del reporte
        if ($request->filled('reporte_id')) {
            $query->where('folio', $request->reporte_id);
        }

        // Filtro por alcaldía
        if ($request->filled('alcaldia_id')) {
            $query->where('alcaldia_id', $request->alcaldia_id);
        }
        
        // Filtro por estatus
        if ($request->filled('estatus')) {
            $query->where('estatus', $request->estatus);
        } else {
            // Mostrar solo activos si no se filtró
            $query->activos();
        }


        // Filtro por nombre del solicitante
        if ($request->filled('nombre_solicitante')) {
            $query->where('nombre_solicitante', 'like', '%' . $request->nombre_solicitante . '%');
        }

        

        $alcaldias = Alcaldia::all();
        // Paginación + conservar filtros
        $reportes = $query->paginate(10)->appends($request->all());

        $alcaldias = Alcaldia::all();
        $colonias = DB::table('colonias')->get();

        return view('reportes.index', compact('reportes', 'alcaldias', 'colonias'));
    }


    public function create(Request $request)
{
    $user = Auth::user();
    $backParam = $request->input('back', 'index'); // index por defecto

    if ($backParam === 'porAlcaldia' && $request->filled('alcaldia_id')) {
        $back = route('reportes.porAlcaldia', ['id' => $request->alcaldia_id]);
    } else {
        $back = route('reportes.index');
    }

    $alcaldias = DB::table('alcaldias')->get();

    return view('reportes.create', compact('alcaldias', 'user', 'back'));
}


    public function store(Request $request)
    {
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

        $user = Auth::user();

        $reporte = new Reporte($request->all());
        $reporte->user_id = $user->id;
        $reporte->organismo = 'SACMEX';
        $reporte->extraccion = $request->has('extraccion');
        $reporte->lavado = $request->has('lavado');
        $reporte->llenado = $request->has('llenado');
        $reporte->save();

        // Generar folio y guardar
        $numero = $reporte->id; // el ID que ya tiene después de guardar
        $reporte->folio = 'SEGIAGUA-' . date('Ymd') . '-' . str_pad($numero, 4, '0', STR_PAD_LEFT);
        $reporte->save(); // actualizar el folio en la base de datos

        // Crear procesos relacionados
        $tipos = [];
        if ($reporte->extraccion) $tipos[] = 'vaciado';
        if ($reporte->lavado) $tipos[] = 'lavado';
        if ($reporte->llenado) $tipos[] = 'llenado';

        foreach ($tipos as $tipo) {
            $proceso = new Proceso();
            $proceso->report_id = $reporte->id;
            $proceso->tipo = $tipo;
            $proceso->user_id = $user->id;
            $proceso->organismo = $reporte->organismo;
            $proceso->estado = 'pendiente';
            $proceso->completado = 0;
            $proceso->save();
        }

    return redirect()->route('reportes.create')
    ->with('success', 'El reporte se guardó correctamente');

    }

    public function show($id, Request $request)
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
        ->first();

    $usuarioId = Auth::id();
    $rol = Auth::user()->rol; // o el campo real en tu modelo User
    $backParam = $request->input('back', 'index'); // index por defecto

    // decidir a dónde regresar
    if ($backParam === 'porAlcaldia' && $request->filled('alcaldia_id')) {
        $back = route('reportes.porAlcaldia', ['id' => $request->alcaldia_id]);
    } else {
        $back = route('reportes.index');
    }

    // procesos filtrados por usuario y rol
    $procesoQuery = Proceso::with('reporte')
        ->where('report_id', $id)
        ->where('user_id', $usuarioId);

    if ($rol === 'llenador') {
        $procesoQuery->where('tipo', 'llenado');
    } elseif ($rol === 'extractor') {
        $procesoQuery->where('tipo', 'extraccion');
    } elseif ($rol === 'lavador') {
        $procesoQuery->where('tipo', 'lavado');
    }

    $proceso = $procesoQuery->first();

    if (!$proceso) {
        return view('reportes.show', compact('id', 'reporte', 'back'))
            ->with('advertencia', 'No hay proceso asignado para este reporte.');
    }

    return view('reportes.show', compact('id', 'reporte', 'proceso', 'back'));
}


    public function edit($id, Request $request)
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
         $rol = Auth::user()->rol; // o el campo real en tu modelo User
         $backParam = $request->input('back', 'index'); // index por defecto

        // decidir a dónde regresar
        if ($backParam === 'porAlcaldia' && $request->filled('alcaldia_id')) {
            $back = route('reportes.porAlcaldia', ['id' => $request->alcaldia_id]);
        } else {
            $back = route('reportes.index');
        }

            return view('reportes.edit', compact('reporte', 'alcaldias', 'colonias', 'back'));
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


    public function eliminar($id)
    {
        // Buscar el proceso
        $reporte = Reporte::findOrFail($id);

        // Cambiar el estado del proceso
        $reporte->estatus = 'eliminado';
        $reporte->save();
        return redirect()->route('reportes.index')->with('success', 'Reporte eliminado!');
    }

    public function reactivar($id)
    {
        $reporte = Reporte::findOrFail($id);

        // Solo permitir reactivar si estaba eliminado
        if ($reporte->estatus === 'eliminado') {
            $reporte->estatus = 'pendiente'; // o el estatus que quieras asignar
            $reporte->save();

            return redirect()->back()->with('success', 'Reporte reactivado correctamente.');
        }

        return redirect()->back()->with('error', 'El reporte no está eliminado.');
    }

    public function colonias($alcaldia_id)
    {
        $colonias = DB::table('colonias')
            ->where('alcaldia_id', $alcaldia_id)
            ->select('id', 'nombre', 'codigo_postal')
            ->get();

        return response()->json($colonias);
    }

    public function porAlcaldia($id, Request $request)
    {
        $alcaldia = Alcaldia::findOrFail($id);

        // Colonias de la alcaldía
        $colonias = DB::table('colonias')
            ->where('alcaldia_id', $id)
            ->select('id', 'nombre', 'codigo_postal')
            ->get();

        // Consulta base con join a colonias para traer el nombre
        $query = DB::table('reportes')
            ->leftJoin('colonias', 'reportes.colonia', '=', 'colonias.id')
            ->leftJoin('users', 'reportes.user_id', '=', 'users.id')
            ->select(
                'reportes.*',
                'colonias.nombre as nombre_colonia',
                'users.name as nombre_capturista'
            )
            ->where('reportes.alcaldia_id', $id);

        // Filtro por ID del reporte
        if ($request->filled('folio')) {
            $query->where('reportes.folio', $request->folio);
        }

        // Filtro por colonia
        if ($request->filled('colonia')) {
            $query->where('reportes.colonia', $request->colonia);
        }

        // Filtro por estatus
        if ($request->filled('estatus')) {
            $query->where('reportes.estatus', $request->estatus);
        }

        $reportes = $query->paginate(10);
        foreach ($reportes as $reporte) {
            $reporte->procesos = DB::table('procesos')
                ->where('report_id', $reporte->id)
                ->get();
        }

        return view('reportes.por-alcaldia', compact('reportes', 'alcaldia', 'colonias'));
        
    }

    
}

