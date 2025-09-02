@extends('layouts.app-master')

@section('content')
<div class="mt-3">
    <a href="{{ route('admin.home') }}">
        <img src="{{ asset('assets/img/volver-atras.png') }}" width="35" height="35" alt="Volver">
    </a><br>
</div>
<style>
    /* Botón Ver (azul) */
    .btn-ver {
        color: #0d6efd;
        border: 1px solid #0d6efd;
        background-color: transparent;
    }
    .btn-ver:hover {
        background-color: rgba(13, 110, 253, 0.1);
        color: #0d6efd;
    }

    /* Botón Editar (amarillo) */
    .btn-editar {
        color: #ffc107;
        border: 1px solid #ffc107;
        background-color: transparent;
    }
    .btn-editar:hover {
        background-color: rgba(255, 193, 7, 0.15);
        color: #ffc107;
    }

    /* Botón Eliminar (rojo) */
    .btn-eliminar {
        color: #dc3545;
        border: 1px solid #dc3545;
        background-color: transparent;
    }
    .btn-eliminar:hover {
        background-color: rgba(220, 53, 69, 0.15);
        color: #dc3545;
    }

    /* Botón Proceso (verde/azul claro) */
    .btn-proceso {
        color: #20c997;
        border: 1px solid #20c997;
        background-color: transparent;
    }
    .btn-proceso:hover {
        background-color: rgba(32, 201, 151, 0.15);
        color: #20c997;
    }

    .badge-morado {
        background-color: rgb(168, 96, 168);
        color: black !important ;
    }

    .badge-naranja {
        background-color: orange;
        color: black !important;
    }

    .badge-verde {
        background-color: rgb(124, 204, 100);
        color: black !important;
    }

    .badge-azul {
        background-color: rgb(129, 236, 240);
        color: black !important;
    }

    .badge-amarillo {
        background-color: rgb(250, 228, 101);
        color: black !important;
    }

    .badge-rojo {
        background-color: rgb(252, 127, 111);
        color: black !important;
    }

</style>

<div class="container py-4">
    <h3 class="mb-4 text-center">Reportes de la alcaldía: {{ $alcaldia->nombre }}</h3>
    <a href="{{ route('reportes.create', ['back' => 'porAlcaldia', 'alcaldia_id' => $alcaldia->id]) }}" 
        class="btn btn-success mb-3">Nuevo Reporte</a><br>
    <br>
    @if ($reportes->isEmpty())
        <div class="alert alert-info text-center">No hay reportes para esta alcaldía.</div>
    @else
        {{-- Formulario de filtro --}}
        <form method="GET" action="{{ route('reportes.porAlcaldia', ['id' => $alcaldia->id]) }}" class="mb-3">
            <input type="hidden" name="alcaldia_id" value="{{ $alcaldia->id }}">
            <div class="row g-2 align-items-center">
                {{-- Folio --}}
                <div class="col-12 col-md-3">
                    <label for="folio" class="form-label">Folio reporte:</label>
                    <input type="text" name="folio" id="folio" class="form-control" value="{{ request('folio') }}">
                </div>
                {{-- Colonia --}}
                <div class="col-12 col-md-4">
                    <label for="colonia" class="form-label">Filtrar por colonia:</label>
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
                <div class="col-12 col-md-3">
                    <label for="estatus" class="form-label">Estatus:</label>
                    <select name="estatus" id="estatus" class="form-select" onchange="this.form.submit()">
                        <option value="">Todos</option>
                        <option value="pendiente" {{ request('estatus') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                        <option value="en_proceso" {{ request('estatus') == 'en_proceso' ? 'selected' : '' }}>En proceso</option>
                        <option value="incompleto" {{ request('estatus') == 'incompleto' ? 'selected' : '' }}>Incompleto</option>
                        <option value="completado" {{ request('estatus') == 'completado' ? 'selected' : '' }}>Completado</option>
                        <option value="cancelado" {{ request('estatus') == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                        <option value="eliminado" {{ request('estatus') == 'eliminado' ? 'selected' : '' }}>Eliminado</option>
                    </select>
                </div>
                {{-- Botón --}}
                <div class="col-12 col-md-2">
                    <label class="form-label d-block">&nbsp;</label>
                    <button type="submit" class="btn btn-secondary w-80">Filtrar</button>
                </div>
            </div>
        </form>

        {{-- Tabla responsiva --}}
        <div class="table-responsive">
            <table class="table table-bordered align-middle text-center">
                <thead class="table-light">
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
                        @php
                            $procesoActivo    = $reporte->procesos->firstWhere('estado', 'en_proceso');
                            $procesoCancelado = $reporte->procesos->firstWhere('estado', 'cancelado');
                        @endphp
                        <tr>
                            <td>{{ $reporte->folio }}</td>
                            <td>{{ $reporte->nombre_colonia }}</td>
                            <td>
                                @switch($reporte->estatus)
                                    @case('pendiente')
                                        <span class="badge badge-amarillo">Pendiente</span>
                                        @break

                                    @case('en_proceso')
                                        <span class="badge badge-azul">En proceso</span>
                                        @break

                                    @case('completado')
                                        <span class="badge badge-verde">Completado</span>
                                        @break

                                    @case('incompleto')
                                        <span class="badge badge-naranja">Incompleto</span>
                                        @break

                                    @case('cancelado')
                                        <span class="badge badge-rojo">Cancelado</span>
                                        @break

                                    @case('eliminado')
                                        <span class="badge badge-morado">Eliminado</span>
                                        @break
                                @endswitch
                            </td>
                            <td>{{ \Carbon\Carbon::parse($reporte->created_at)->format('d/m/Y') }}</td>
                            <td class="d-flex flex-wrap gap-1">
                                
                                {{-- Ver --}}
                                <a href="{{ route('reportes.show', ['id' => $reporte->id, 'back' => 'porAlcaldia', 'alcaldia_id' => $alcaldia->id]) }}" 
                                class="btn btn-sm btn-primary"
                                data-bs-toggle="tooltip" 
                                data-bs-placement="top" 
                                title="Ver reporte">
                                    <i class="fas fa-eye"></i>
                                </a>    
                                {{-- Eliminar --}}
                                {{-- Si el reporte está eliminado --}}
                                    @if($reporte->estatus === 'eliminado')
                                        <form action="{{ route('reportes.reactivar', $reporte->id) }}" method="POST" class="d-inline" 
                                            onsubmit="return confirm('¿Desea reactivar este reporte?')">
                                            @csrf
                                            @method('PUT')
                                            <button 
                                                type="submit" 
                                                class="btn btn-sm btn-danger" 
                                                data-bs-toggle="tooltip" 
                                                data-bs-placement="top" 
                                                title="Reporte eliminado, reactivar">
                                                <i class="fas fa-redo"></i>
                                            </button>
                                        </form>
                                    @else
                                        {{-- Editar --}}
                                        <a href="{{ route('reportes.edit', ['id' => $reporte->id, 'back' => 'porAlcaldia', 'alcaldia_id' => $alcaldia->id]) }}" 
                                            class="btn btn-sm btn-warning" 
                                            data-bs-toggle="tooltip" 
                                            data-bs-placement="top" 
                                            title="Editar reporte">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        {{-- Eliminar (solo si tiene permiso) --}}
                                        @if(auth()->user()->hasPermission('eliminar_reportes'))
                                            <form method="POST" action="{{ route('reportes.delete', ['id' => $reporte->id]) }}" 
                                                class="delete-form d-inline" 
                                                data-message="¿Seguro que quieres eliminar el reporte {{ $reporte->folio }}?">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                data-bs-toggle="tooltip" 
                                                data-bs-placement="top" 
                                                class="btn btn-sm btn-danger" 
                                                title="Eliminar reporte">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    @endif

                                {{-- Cancelar proceso --}}
                                @if ($procesoActivo)
                                    <form action="{{ route('procesos.cancelar', $procesoActivo->id) }}" 
                                        method="POST" 
                                        class="form-form d-inline" 
                                        data-message="¿Seguro que deseas cancelar este proceso?">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" 
                                                class="btn btn-sm btn-outline-warning cancelar-btn"
                                                data-bs-toggle="tooltip" 
                                                data-bs-placement="top" 
                                                title="Cancelar {{ ucfirst($procesoActivo->tipo) }}">
                                            <i class="fas fa-ban"></i>
                                        </button>
                                    </form>
                                    {{-- Ver proceso mientras está en proceso --}}
                                    <a href="{{ route('asignar.extraccion', ['reporte' => $reporte->id, 'back' => 'porAlcaldia', 'alcaldia_id' => $alcaldia->id]) }}" 
                                        class="btn btn-sm btn-outline-info"
                                        data-bs-toggle="tooltip" data-bs-placement="top" 
                                        title="Ver proceso">
                                            <i class="fas fa-clipboard-check"></i>
                                    </a>
                                @elseif ($procesoCancelado)
                                    <form action="{{ route('procesos.reactivar', $procesoCancelado->id) }}" 
                                        method="POST" 
                                        class="d-inline" 
                                        onsubmit="return confirm('¿Desea reactivar este proceso?')">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" 
                                                class="btn btn-sm btn-info"
                                                data-bs-toggle="tooltip" 
                                                data-bs-placement="top" 
                                                title="Reactivar proceso">
                                            <i class="fas fa-redo"></i>
                                        </button>
                                    </form>
                                @elseif ($reporte->estatus === 'pendiente')
                                    <a href="{{ route('asignar.extraccion', ['reporte' => $reporte->id, 'back' => 'porAlcaldia', 'alcaldia_id' => $alcaldia->id]) }}" 
                                    class="btn btn-sm btn-success"
                                    data-bs-toggle="tooltip" 
                                    data-bs-placement="top" 
                                    title="Asignar proceso">
                                        <i class="fas fa-tasks"></i>
                                    </a>
                                @elseif ($reporte->estatus === 'completado')
                                    <a href="{{ route('asignar.extraccion', $reporte->id) }}" 
                                    class="btn btn-sm btn-outline-info"
                                    data-bs-toggle="tooltip" 
                                    data-bs-placement="top" 
                                    title="Ver proceso">
                                        <i class="fas fa-clipboard-check"></i>
                                    </a>
                                @endif
                            </td>

                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Paginación --}}
        <div class="mt-3 text-center">
            @if ($reportes->total() > 0)
                <p>
                    Mostrando del <strong>{{ $reportes->firstItem() }}</strong> al 
                    <strong>{{ $reportes->lastItem() }}</strong> de 
                    <strong>{{ $reportes->total() }}</strong> reportes.
                </p>
            @endif
            <div class="d-flex justify-content-center">
                {{ $reportes->links() }}
            </div>
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.delete-form').forEach(form => {
        let tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
             })

        form.addEventListener('submit', function (e) {
            e.preventDefault();

            let message = this.dataset.message || "¿Estás seguro?";
            
            // Detectamos el tipo de acción según clase del botón
            let button = form.querySelector('button');
            let color = '#3085d6'; // azul por defecto
            if(button.classList.contains('cancelar-btn')) color = '#95C408';

            if(button.classList.contains('text-warning')) color = '#95C408'; // amarillo
            if(button.classList.contains('text-danger')) color = '#d33';      // rojo
            if(button.classList.contains('text-info')) color = '#17a2b8';    // azul claro

            Swal.fire({
                title: 'Confirmar acción',
                text: message,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: color,
                cancelButtonColor: '#6c757d', // gris para cancelar
                confirmButtonText: 'Sí, eliminar',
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

