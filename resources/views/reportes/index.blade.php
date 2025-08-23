@extends('layouts.app-master') 
@section('content')
    <div class="mt-3">
        <a href="{{ url()->previous() }}" class="btn btn-secondary">← Volver</a>
    </div><br>
<div class="container">
    <h1>Mis reportes</h1>

    <a href="{{ route('reportes.create') }}" class="btn btn-success mb-3">Nuevo Reporte</a>

    {{-- Formulario de filtro --}}
    <form method="GET" action="{{ route('reportes.index') }}" class="mb-3">
        <div class="row g-2 align-items-center">
            {{-- ID --}}
            <div class="col-auto">
                <label for="reporte_id" class="col-form-label">Folio reporte:</label>
            </div>
            <div class="col-auto">
                <input type="text" name="reporte_id" id="reporte_id" class="form-control" value="{{ request('reporte_id') }}">
            </div>
            {{-- Alcaldía --}}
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
            {{-- Estatus --}}
            <div class="col-auto">
                <label for="estatus" class="col-form-label">Estatus:</label>
                <select name="estatus" id="estatus" class="form-select">
                    <option value="">Todos</option>
                    <option value="pendiente" {{ request('estatus') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                    <option value="en_proceso" {{ request('estatus') == 'en_proceso' ? 'selected' : '' }}>En proceso</option>
                    <option value="incompleto" {{ request('estatus') == 'incompleto' ? 'selected' : '' }}>Incompleto</option>
                    <option value="completado" {{ request('estatus') == 'completado' ? 'selected' : '' }}>Completado</option>
                </select>
            </div>

            {{-- Nombre del solicitante --}}
            <div class="col-auto">
                <label for="nombre_solicitante" class="col-form-label">Nombre del solicitante:</label>
                <input type="text" name="nombre_solicitante" class="form-control" value="{{ request('nombre_solicitante') }}">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-secondary">Filtrar</button>
            </div>
        </div>
    </form>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Folio</th>
                <th>Solicitante</th>
                <th>Alcaldía</th>
                <th>Estatus</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($reportes as $reporte)
                <tr>
                    <td>{{ $reporte->folio }}</td>
                    <td>{{ $reporte->nombre_solicitante }}</td>
                    <td>{{ $reporte->alcaldia->nombre ?? 'Sin alcaldía' }}</td>
                    <td>{{ $reporte->estatus }}</td>
                    <td class="d-flex gap-1">
                        <a href="{{ route('reportes.show', ['id' => $reporte->id]) }}" class="btn btn-primary btn-sm">Ver</a>
                        <a href="{{ route('reportes.edit', ['id' => $reporte->id]) }}" class="btn btn-warning btn-sm">Editar</a>
                        @if(auth()->user()->hasPermission('eliminar_reportes'))
                            <form method="POST" action="{{ route('reportes.delete', ['id' => $reporte->id]) }}" class="form-confirm d-inline" data-message="¿Seguro que quieres eliminar el reporte {{ $reporte->folio }}?">
                                @csrf
                                @method('PUT')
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
            @empty
                <tr>
                    <td colspan="5">No hay reportes disponibles.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    @if ($reportes->total() > 0)
        <p>
            Mostrando del <strong>{{ $reportes->firstItem() }}</strong> al 
            <strong>{{ $reportes->lastItem() }}</strong> de 
            <strong>{{ $reportes->total() }}</strong> reportes.
        </p>
    @endif
    <div class="d-flex justify-content-center mt-3">
        {{ $reportes->links() }}
    </div>
</div>
@endsection
@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.form-confirm').forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault();

                let message = this.dataset.message || "¿Estás seguro?";

                Swal.fire({
                    title: 'Confirmar acción',
                    text: message,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Sí, continuar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });

        // SweetAlert en caso de éxito
        @if(session('success'))
            Swal.fire({
                title: '¡Éxito!',
                text: '{{ session("success") }}',
                icon: 'success',
                confirmButtonText: 'OK'
            });
        @endif
    });
</script>
@endsection


