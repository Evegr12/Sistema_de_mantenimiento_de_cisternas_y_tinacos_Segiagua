@extends('layouts.app-master')

@section('content')
    <h3>Detalle del Proceso</h3>

    <div class="card mt-3">
        <div class="card-header">Información del Reporte</div>
        <div class="card-body">
            <p><strong>Reporte:</strong> {{ $proceso->reporte->folio}}</p>
            <p><strong>Solicitante:</strong> {{ $proceso->nombre_solicitante }}</p>
            <p><strong>Dirección:</strong> 
                {{ $proceso->calle }}, {{ $proceso->num_ext }},<br>
                Col. {{ $proceso->colonia_nombre }}, {{ $proceso->alcaldia_nombre }}, C.P. {{ $proceso->codigo_postal }}
            </p>
        </div>
    </div>

    <div class="card mt-3">
        <div class="card-header">Información del Proceso</div>
        <div class="card-body">
            <p><strong>Estado:</strong> 
                @if($proceso->estado === 'completado')
                    <span class="badge bg-success">Completado</span>
                @elseif($proceso->estado === 'en_proceso')
                    <span class="badge bg-primary">En proceso</span>
                @else
                    <span class="badge bg-secondary">{{ ucfirst($proceso->estado) }}</span>
                @endif
            </p>
            <p><strong>Fecha de asignación:</strong> {{ $proceso->fecha_hora_asignacion ? $proceso->fecha_hora_asignacion->format('d/m/Y H:i') : 'No asignado' }}</p>
            <p><strong>Placa de la pipa:</strong> {{ $proceso->placa_pipa ?? 'No registrado' }}</p>
            <p><strong>Metros de manguera usados:</strong> {{ $proceso->metros_manguera ?? 'No registrado' }}</p>
            <p><strong>Observaciones:</strong> {{ $proceso->observaciones ?? 'No hay observaciones' }}</p>
            <p><strong>Fecha de finalización:</strong> {{ $proceso->fecha_hora_finalizacion ? $proceso->fecha_hora_finalizacion->format('d/m/Y H:i') : 'No finalizado' }}</p>
        </div>
    </div>

    <a href="{{ url()->previous() }}" class="btn btn-secondary mt-3">Regresar</a>
@endsection
