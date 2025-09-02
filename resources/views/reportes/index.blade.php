@extends('layouts.app-master') 
@section('content')
<div class="mt-3">
    <a href="{{ route('admin.home') }}" >
        <img src="{{ asset('assets/img/volver-atras.png') }}" width="35" height="35" alt="">
    </a><br><br>
    <div class="mt-3">
</div>

</div>

<style>
    /* Texto del botón cancelar en mostaza */
    .cancelar-btn {
        color: #f1c500 !important; /* tu tono mostaza */
        font-weight: 500;
        border-color: #ffc107 !important;;
        background-color: transparent !important;; 
    }
    .cancelar-btn:hover {
        background-color: rgba(255, 193, 7, 0.15) !important;; /* amarillo muy suave */
        color: #ffc107 !important;;
        border-color: #ffc107!important;;
    }
    .footer{
         background-color: #262626;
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

<div class="container">
    <h1>Mis reportes</h1>

    <a href="{{ route('reportes.create') }}" class="btn btn-success mb-3">Nuevo Reporte</a>

    {{-- Formulario de filtro --}}
    <form method="GET" action="{{ route('reportes.index')}}" class="mb-3" >
        <div class="row g-3">
            {{-- Folio --}}
            <div class="col-md-3">
                <label for="reporte_id" class="form-label">Folio reporte:</label>
                <input type="text" name="reporte_id" id="reporte_id" 
                       class="form-control" value="{{ request('reporte_id') }}">
            </div>

            {{-- Alcaldía --}}
            <div class="col-md-2">
                <label for="alcaldia" class="form-label">Filtrar por alcaldía:</label>
                <select name="alcaldia_id" id="alcaldia" class="form-select">
                    <option value="">Todas</option>
                    @foreach ($alcaldias as $alcaldia)
                        <option value="{{ $alcaldia->id }}" 
                            {{ request('alcaldia_id') == $alcaldia->id ? 'selected' : '' }}>
                            {{ $alcaldia->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Estatus --}}
            <div class="col-md-2">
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

            {{-- Nombre solicitante --}}
            <div class="col-md-3">
                <label for="nombre_solicitante" class="form-label">Nombre del solicitante:</label>
                <input type="text" name="nombre_solicitante" class="form-control" 
                       value="{{ request('nombre_solicitante') }}">
            </div>

            {{-- Botón --}}
            <div class="col-12 col-md-2">
                <label class="form-label d-block">&nbsp;</label>
                <button type="submit" class="btn btn-secondary w-80">Filtrar</button>
            </div>

        </div>
    </form>

    <div class="table-responsive">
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
                    @php
                        $procesoActivo    = $reporte->procesos->firstWhere('estado', 'en_proceso');
                        $procesoCancelado = $reporte->procesos->firstWhere('estado', 'cancelado');
                    @endphp
                    <tr>
                        <td>{{ $reporte->folio }}</td>
                        <td>{{ $reporte->nombre_solicitante }}</td>
                        <td>{{ $reporte->alcaldia->nombre ?? 'Sin alcaldía' }}</td>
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
                        <td class="d-flex flex-wrap gap-1">
                            {{-- Ver --}}
                            <a href="{{ route('reportes.show', ['id' => $reporte->id, 'back' => 'index']) }}" 
                            class="btn btn-sm btn-primary"
                            data-bs-toggle="tooltip" 
                            data-bs-placement="top" 
                            title="Ver reporte">
                                <i class="fas fa-eye"></i>
                            </a>

                            {{-- Editar --}}
                            <a href="{{ route('reportes.edit', ['id' => $reporte->id, 'back' => 'index']) }}" 
                            class="btn btn-sm btn-warning"
                            data-bs-toggle="tooltip" 
                            data-bs-placement="top" 
                            title="Editar reporte">
                                <i class="fas fa-edit"></i>
                            </a>

                            {{-- Eliminar --}}
                            @if(auth()->user()->hasPermission('eliminar_reportes'))
                                <form method="POST" 
                                    action="{{ route('reportes.delete', ['id' => $reporte->id]) }}" 
                                    class="form-confirm d-inline" 
                                    data-message="¿Seguro que quieres eliminar el reporte {{ $reporte->folio }}?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="btn btn-sm btn-danger"
                                            data-bs-toggle="tooltip" 
                                            data-bs-placement="top" 
                                            title="Eliminar reporte">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            @endif

                            {{-- Cancelar proceso --}}
                            @if ($procesoActivo)
                                <form action="{{ route('procesos.cancelar', $procesoActivo->id) }}" 
                                    method="POST" 
                                    class="form-confirm d-inline" 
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
                                <a href="{{ route('asignar.extraccion', ['reporte' => $reporte->id, 'back' => 'index']) }}" 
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
                                <a href="{{ route('asignar.extraccion', ['reporte' => $reporte->id, 'back' => 'index']) }}" 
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
                @empty
                    <tr>
                        <td colspan="5">No hay reportes disponibles.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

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


