@extends('layouts.app-master')

@section('content')
<div class="mt-3">
    <a href="{{ $back }}">
        <img src="{{ asset('assets/img/volver-atras.png') }}" width="35" height="35" alt="Volver">
    </a><br>
</div>
<div class="container mt-4" style="max-width: 800px;">
    @csrf
    <div class="card mb-3">
        <div class="card-header fw-bold">Reporte {{ $reporte->folio }}</div>
        <div class="card-body">
            <div class="row mb-2">
                <div class="col-md-6"><strong>Organismo:</strong> {{ $reporte->organismo }}</div>
                <div class="col-md-6"><strong>Capturista:</strong> {{ $reporte->nombre_capturista }}</div>
            </div>
            <div class="row mb-2">
                <div class="col-md-6"><strong>Fecha de Reporte:</strong> {{ date('d/m/Y H:i', strtotime($reporte->created_at)) }}</div>
                <div class="col-md-6"><strong>Última Actualización:</strong> {{ date('d/m/Y H:i', strtotime($reporte->updated_at)) }}</div>
            </div>
            <div class="row mb-2">
                <div class="col-md-6"><strong>Estado:</strong> {{ $reporte->estatus }}</div>
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header fw-bold">Datos del Solicitante</div>
        <div class="card-body">
            <div class="row mb-2">
                <div class="col-md-6"><strong>Nombre:</strong> {{ $reporte->nombre_solicitante }}</div>
                <div class="col-md-6"><strong>Teléfono:</strong> {{ $reporte->num_cel }}</div>
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header fw-bold">Contactos Adicionales</div>
        <div class="card-body">
            @if($reporte->nombre_1ercontacto || $reporte->num_cel_1ercontacto)
                <p>1er Contacto: {{ $reporte->nombre_1ercontacto }} - {{ $reporte->num_cel_1ercontacto }}</p>
            @endif
            @if($reporte->nombre_2docontacto || $reporte->num_cel_2docontacto)
                <p>2do Contacto: {{ $reporte->nombre_2docontacto }} - {{ $reporte->num_cel_2docontacto }}</p>
            @endif
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header fw-bold">Dirección</div>
        <div class="card-body">
            <div class="row mb-2">
                <div class="col-md-6"><strong>Tipo de lugar:</strong> {{ $reporte->tipo_lugar }}</div>
                <div class="col-md-6"><strong>Alcaldía:</strong> {{ $reporte->nombre_alcaldia }}</div>
            </div>
            <div class="row mb-2">
                <div class="col-md-6"><strong>Colonia:</strong> {{ $reporte->nombre_colonia }}</div>
                <div class="col-md-6"><strong>Código postal:</strong> {{ $reporte->codigo_postal }}</div>   
            </div>
            <div class="row mb-2">
                <div class="col-md-6"><strong>Calle:</strong> {{ $reporte->calle }}</div>
                <div class="col-md-6"><strong>Ext.:</strong> {{ $reporte->num_ext }}</div>
            </div>
            <div class="row mb-2">
                <div class="col-md-6"><strong>Int.:</strong> {{ $reporte->num_int }}</div>
            </div>
    </div>

    <div class="card mb-3">
        <div class="card-header fw-bold">Tanques y Cisternas</div>
        <div class="card-body">
            <div class="row mb-2">
                <div class="col-md-6">Número de Tinacos: {{ $reporte->num_tinacos }}</div>
                <div class="col-md-6">Capacidad de Tinacos (L):{{ $reporte->capacidad_tinacos }}</div>
            </div>
            <div class="row mb-2">
                <div class="col-md-6">Número de Cisternas: {{ $reporte->num_cisternas }}</div>
                <div class="col-md-6">Capacidad de Cisternas (L): {{ $reporte->capacidad_cisternas }}</div>
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header fw-bold">Servicios Requeridos</div>
        <div class="card-body">
            <ul class="mb-0">
                @if($reporte->extraccion) <li>Extracción</li> @endif
                @if($reporte->lavado) <li>Lavado</li> @endif
                @if($reporte->llenado) <li>Llenado</li> @endif
            </ul>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header fw-bold">Descripción Adicional</div>
        <div class="card-body">
            <p class="mb-0">{{ $reporte->descripcion }}</p>
        </div>
    </div>

    <div class="text-center d-flex flex-wrap gap-2 justify-content-center">
    {{-- Editar --}}
    <a href="{{ route('reportes.edit', ['id' => $reporte->id, 'back' => $back ?? 'index', 'alcaldia_id' => $reporte->alcaldia_id ?? null]) }}" 
       class="btn btn-sm btn-warning"
       data-bs-toggle="tooltip" 
       data-bs-placement="top" 
       title="Editar reporte">
        <i class="fas fa-edit"></i>
    </a>

    {{-- Eliminar --}}
    @if(auth()->user()->hasPermission('eliminar_reportes'))
        <form action="{{ route('reportes.delete', ['id' => $reporte->id]) }}" method="POST" 
              class="form-confirm d-inline" 
              data-message="¿Seguro que quieres eliminar el reporte {{ $reporte->folio }}?">
            @csrf
            @method('DELETE')
            <button type="submit" 
                    class="btn btn-danger btn-sm"
                    data-bs-toggle="tooltip" 
                    data-bs-placement="top" 
                    title="Eliminar reporte">
                <i class="fas fa-trash"></i>
            </button>
        </form>
    @endif

    {{-- Asignar o ver proceso --}}
    @php
        $procesoRoute = ['reporte' => $reporte->id, 'back' => $back ?? 'index', 'alcaldia_id' => $reporte->alcaldia_id ?? null];
    @endphp

    @if ($reporte->estatus === 'pendiente')
        <a href="{{ route('asignar.extraccion', $procesoRoute) }}" 
           class="btn btn-success btn-sm"
           data-bs-toggle="tooltip" 
           data-bs-placement="top" 
           title="Asignar proceso">
            <i class="fas fa-tasks"></i>
        </a>
    @elseif ($reporte->estatus === 'completado')
        <a href="{{ route('asignar.extraccion', $procesoRoute) }}" 
           class="btn btn-outline-info btn-sm"
           data-bs-toggle="tooltip" 
           data-bs-placement="top" 
           title="Ver proceso">
            <i class="fas fa-clipboard-check"></i>
        </a>
    @endif

    {{-- Volver --}}
    <a href="{{ $back ?? route('reportes.index') }}" 
       class="btn btn-secondary btn-sm"
       data-bs-toggle="tooltip" 
       data-bs-placement="top" 
       title="Volver">
        <i class="fas fa-arrow-left"></i>
    </a>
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
