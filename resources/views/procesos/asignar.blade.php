@extends('layouts.app-master')

@section('content')
<div class="container">
    <h4>Asignar procesos al reporte #{{ $reporte->folio }}</h4>

    @php
        $procesos = $reporte->procesos->keyBy('tipo');
        $requiereVaciado = $reporte->extraccion;
        $requiereLavado = $reporte->lavado;
        $requiereLlenado = $reporte->llenado;
    @endphp

    {{-- Proceso de Vaciado --}}
    @if($requiereVaciado)
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            Proceso de Vaciado
        </div>
        <div class="card-body">
            @if(isset($procesos['vaciado']) && $procesos['vaciado']->usuario)
                <p><strong>Asignado a:</strong> {{ $procesos['vaciado']->usuario->name }}</p>
                <p><strong>Fecha de asignación:</strong> {{ $procesos['vaciado']->fecha_hora_asignacion }}</p>
                <p><strong>Estado:</strong> {{ ucfirst($procesos['vaciado']->estado) }}</p>
                <p><strong>Fecha de finalización:</strong> {{ $procesos['vaciado']->fecha_hora_finalizacion }}</p>
            @else
                <form action="{{ route('procesos.asignarProceso') }}" method="POST">
                    @csrf
                    <input type="hidden" name="report_id" value="{{ $reporte->id }}">
                    <input type="hidden" name="tipo" value="vaciado">

                    <div class="mb-2">
                        <label>Asignar a extractor:</label>
                        <select name="asignado_a" class="form-control" required>
                            @foreach($extractores as $u)
                                <option value="{{ $u->id }}">{{ $u->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button class="btn btn-primary">Asignar</button>
                </form>
            @endif
        </div>
    </div>
    @endif

    {{-- Proceso de Lavado --}}
    @if($requiereLavado)
        @if(!$requiereVaciado || (isset($procesos['vaciado']) && $procesos['vaciado']->estado === 'completado'))
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    Proceso de Lavado
                </div>
                <div class="card-body">
                    @if(isset($procesos['lavado']) && $procesos['lavado']->usuario)
                        <p><strong>Asignado a:</strong> {{ $procesos['lavado']->usuario->name }}</p>
                        <p><strong>Fecha de asignación:</strong> {{ $procesos['lavado']->fecha_hora_asignacion }}</p>
                        <p><strong>Estado:</strong> {{ ucfirst($procesos['lavado']->estado) }}</p>
                        <p><strong>Fecha de finalización:</strong> {{ $procesos['lavado']->fecha_hora_finalizacion }}</p>
                    @else
                        <form action="{{ route('procesos.asignarProceso') }}" method="POST">
                            @csrf
                            <input type="hidden" name="report_id" value="{{ $reporte->id }}">
                            <input type="hidden" name="tipo" value="lavado">

                            <div class="mb-2">
                                <label>Asignar a limpiador:</label>
                                <select name="asignado_a" class="form-control" required>
                                    @foreach($lavadores as $u)
                                        <option value="{{ $u->id }}">{{ $u->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <button class="btn btn-success">Asignar</button>
                        </form>
                    @endif
                </div>
            </div>
        @else
            <p class="text-muted">⚠ Esperando que finalice el vaciado...</p>
        @endif
    @endif

    {{-- Proceso de Llenado --}}
    @if($requiereLlenado)
        @php
            // Determinar qué proceso previo debe completarse antes del llenado
            $previoCompletado = false;

            if ($requiereLavado) {
                $previoCompletado = isset($procesos['lavado']) && $procesos['lavado']->estado === 'completado';
            } elseif ($requiereVaciado) {
                $previoCompletado = isset($procesos['vaciado']) && $procesos['vaciado']->estado === 'completado';
            } else {
                $previoCompletado = true; // No hay procesos previos requeridos
            }
        @endphp

        @if($previoCompletado)
            <div class="card mb-4">
                <div class="card-header bg-warning">
                    Proceso de Llenado
                </div>
                <div class="card-body">
                    @if(isset($procesos['llenado']) && $procesos['llenado']->usuario)
                        <p><strong>Asignado a:</strong> {{ $procesos['llenado']->usuario->name }}</p>
                        <p><strong>Fecha de asignación:</strong> {{ $procesos['llenado']->fecha_hora_asignacion }}</p>
                        <p><strong>Estado:</strong> {{ ucfirst($procesos['llenado']->estado) }}</p>
                        <p><strong>Fecha de finalización:</strong> {{ $procesos['llenado']->fecha_hora_finalizacion }}</p>
                    @else
                        <form action="{{ route('procesos.asignarProceso') }}" method="POST">
                            @csrf
                            <input type="hidden" name="report_id" value="{{ $reporte->id }}">
                            <input type="hidden" name="tipo" value="llenado">

                            <div class="mb-2">
                                <label>Asignar a llenador:</label>
                                <select name="asignado_a" class="form-control" required>
                                    @foreach($llenadores as $u)
                                        <option value="{{ $u->id }}">{{ $u->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <button class="btn btn-warning">Asignar</button>
                        </form>
                    @endif
                </div>
            </div>
        @else
            <p class="text-muted">
                ⚠ Esperando que finalice 
                @if($requiereLavado) el lavado 
                @elseif($requiereVaciado) el vaciado 
                @endif
                ...
            </p>
        @endif
    @endif

</div>
@endsection
