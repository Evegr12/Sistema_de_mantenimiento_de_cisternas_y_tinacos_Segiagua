@extends('layouts.app-master')

@section('content')
<div class="mt-3">
    <a href="resources/views/auth.home-admin.blade.php" ><img src="{{ asset('assets/img/volver-atras.png') }}" width="35" height="35" alt=""></a><br><br>
</div>
    <h3 class="mb-3 text-center">Detalle del Proceso</h3>
    <div class="container">
        {{-- Información del Reporte --}}
        <div class="card mb-4 shadow-sm mx-auto" style="max-width: 800px;">
            <div class="card-header fw-bold">Información del Reporte</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <strong>Reporte:</strong> {{ $proceso->reporte->folio }}
                    </div>
                    <div class="col-sm-6">
                        <strong>Solicitante:</strong> {{ $proceso->nombre_solicitante }}
                    </div>
                    <div class="col-12">
                        <strong>Dirección:</strong><br>
                        {{ $proceso->calle }}, {{ $proceso->num_ext }},
                        Col. {{ $proceso->colonia_nombre }}, {{ $proceso->alcaldia_nombre }},
                        C.P. {{ $proceso->codigo_postal }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Información del Proceso --}}
        <div class="card mb-4 shadow-sm mx-auto" style="max-width: 800px;">
            <div class="card-header fw-bold">Información del Proceso</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <strong>Estado:</strong>
                        @if($proceso->estado === 'completado')
                            <span class="badge bg-success">Completado</span>
                        @elseif($proceso->estado === 'en_proceso')
                            <span class="badge bg-primary">En proceso</span>
                        @else
                            <span class="badge bg-secondary">{{ ucfirst($proceso->estado) }}</span>
                        @endif
                    </div>
                    <div class="col-md-4">
                        <strong>Asignación:</strong><br>
                        {{ $proceso->fecha_hora_asignacion ? $proceso->fecha_hora_asignacion->format('d/m/Y H:i') : 'No asignado' }}
                    </div>
                    <div class="col-md-4">
                        <strong>Finalización:</strong><br>
                        {{ $proceso->fecha_hora_finalizacion ? $proceso->fecha_hora_finalizacion->format('d/m/Y H:i') : 'No finalizado' }}
                    </div>
                    <div class="col-md-6">
                        <strong>Placa de la pipa:</strong> {{ $proceso->placa_pipa ?? 'No registrado' }}
                    </div>
                    <div class="col-md-6">
                        <strong>Metros de manguera:</strong> {{ $proceso->metros_manguera ?? 'No registrado' }}
                    </div>
                    <div class="col-12">
                        <strong>Observaciones:</strong><br>
                        {{ $proceso->observaciones ?? 'No hay observaciones' }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
