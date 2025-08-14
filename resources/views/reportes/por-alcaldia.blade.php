@extends('layouts.app-master')

@section('content')
<div class="container py-4">
    <h3 class="mb-4 text-center">Reportes de la alcaldía: {{ $alcaldia->nombre }}</h3>

    @if ($reportes->isEmpty())
        <div class="alert alert-info">No hay reportes para esta alcaldía.</div>
    @else
        {{-- Formulario de filtro --}}
        <form method="GET" action="{{ route('reportes.porAlcaldia', ['id' => $alcaldia->id]) }}" class="mb-3">
            {{-- Alcaldía --}}
            <input type="hidden" name="alcaldia_id" value="{{ $alcaldia->id }}">
            <div class="row g-2 align-items-center">
                {{-- ID --}}
                <div class="col-auto">
                    <label for="folio" class="col-form-label">Folio reporte:</label>
                </div>
                <div class="col-auto">
                    <input type="text" name="folio" id="folio" class="form-control" value="{{ request('folio') }}">
                </div>
                {{-- Colonia --}}
                <div class="col-auto">
                    <label for="colonia" class="col-form-label">Filtrar por colonia:</label>
                </div>
                <div class="col-auto">
                    <select name="colonia" id="colonia" class="form-select">
                        <option value="">Todas</option>
                        @foreach ($colonias as $colonia)
                            <option value="{{ $colonia->nombre }}" {{ request('colonia') == $colonia->nombre ? 'selected' : '' }}>
                                {{ $colonia->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                {{-- Estatus --}}
                <div class="col-auto">
                    <label for="estatus" class="col-form-label">Estatus:</label>
                    <select name="estatus" id="estatus" class="form-select" onchange="this.form.submit()">
                        <option value="">Todos</option>
                        <option value="pendiente" {{ request('estatus') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                        <option value="en_proceso" {{ request('estatus') == 'en_proceso' ? 'selected' : '' }}>En proceso</option>
                        <option value="incompleto" {{ request('estatus') == 'incompleto' ? 'selected' : '' }}>Incompleto</option>
                        <option value="completado" {{ request('estatus') == 'completado' ? 'selected' : '' }}>Completado</option>
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-secondary">Filtrar</button>
                </div>
            </div>
        </form>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Folio</th>
                    <th>Colonia</th>
                    <th>Estado</th>
                    <th>Fecha</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reportes as $reporte)
                    <tr>
                        <td>{{ $reporte->folio }}</td>
                        <td>{{ $reporte->nombre_colonia }}</td>
                        <td>{{ $reporte->estatus }}</td>
                        <td>{{ \Carbon\Carbon::parse($reporte->created_at)->format('d/m/Y') }}</td>
                        <td class="d-flex gap-1">
                            <a href="{{ route('reportes.show', ['id' => $reporte->id]) }}" class="btn btn-primary btn-sm">Ver</a>
                            <a href="{{ route('reportes.edit', ['id' => $reporte->id]) }}" class="btn btn-warning btn-sm">Editar</a>
                            @if(auth()->user()->hasPermission('eliminar_reportes'))
                                <form method="POST" action="{{ route('reportes.delete', ['id' => $reporte->id]) }}" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este reporte?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                </form>
                                @if ($reporte->estatus != 'completado')
                                    <a href="{{ route('asignar.extraccion', $reporte->id) }}" class="btn btn-primary btn-sm">
                                        Asignar proceso
                                    </a> 
                                @endif
                                @if ($reporte->estatus ==='completado')
                                    <a href="{{ route('asignar.extraccion', $reporte->id) }}" class="btn btn-outline-info btn-sm">
                                        Ver proceso
                                    </a> 
                                @endif
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $reportes->links() }}
    @endif

    <div class="mt-3">
        <a href="{{ url()->previous() }}" class="btn btn-secondary">← Volver</a>
    </div>
</div>
@endsection
