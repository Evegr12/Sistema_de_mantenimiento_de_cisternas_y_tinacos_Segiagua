@extends('layouts.app-master') 
@section('content')
<div class="container">
    <h1>Mis reportes</h1>

    <a href="{{ route('reportes.create') }}" class="btn btn-success mb-3">Nuevo Reporte</a>

    {{-- Formulario de filtro --}}
    <form method="GET" action="{{ route('reportes.index') }}" class="mb-3">
        <div class="row g-2 align-items-center">
            <div class="col-auto">
                <label for="alcaldia" class="col-form-label">Filtrar por alcaldía:</label>
            </div>
            <div class="col-auto">
                <select name="alcaldia_id" id="alcaldia" class="form-select">
                    <option value="">Todas</option>
                    @foreach ($alcaldias as $alcaldia)
                        <option value="{{ $alcaldia->id }}" {{ request('alcaldia_id') == $alcaldia->id ? 'selected' : '' }}>
                            {{ $alcaldia->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-secondary">Filtrar</button>
            </div>
        </div>
    </form>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Solicitante</th>
                <th>Alcaldía</th>
                <th>Estatus</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($reportes as $reporte)
                <tr>
                    <td>{{ $reporte->id }}</td>
                    <td>{{ $reporte->nombre_solicitante }}</td>
                    <td>{{ $reporte->alcaldia->nombre ?? 'Sin alcaldía' }}</td>
                    <td>{{ $reporte->estatus }}</td>
                    <td class="d-flex gap-1">
                        <a href="{{ route('reportes.store', ['id' => $reporte->id]) }}" class="btn btn-primary btn-sm">Ver</a>
                        <a href="{{ route('reportes.edit', ['id' => $reporte->id]) }}" class="btn btn-warning btn-sm">Editar</a>
                        <form method="POST" action="{{ route('reportes.delete', ['id' => $reporte->id]) }}" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este reporte?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No hay reportes disponibles.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

