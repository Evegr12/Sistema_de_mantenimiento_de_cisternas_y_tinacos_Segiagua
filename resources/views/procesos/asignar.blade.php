@extends('layouts.app-master')

@section('content')
<div class="container">
    <h1>Asignar procesos al reporte #{{ $reporte->id }}</h1>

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
                <p><strong>Estado:</strong> {{ ucfirst($procesos['vaciado']->estado) }}</p>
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
        @if(isset($procesos['vaciado']) && $procesos['vaciado']->estado === 'completado')
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                Proceso de Lavado
            </div>
            <div class="card-body">
                @if(isset($procesos['lavado']) && $procesos['lavado']->usuario)
                    <p><strong>Asignado a:</strong> {{ $procesos['lavado']->usuario->name }}</p>
                    <p><strong>Estado:</strong> {{ ucfirst($procesos['lavado']->estado) }}</p>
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
        @if(isset($procesos['lavado']) && $procesos['lavado']->estado === 'completado')
        <div class="card mb-4">
            <div class="card-header bg-warning">
                Proceso de Llenado
            </div>
            <div class="card-body">
                @if(isset($procesos['llenado']) && $procesos['llenado']->usuario)
                    <p><strong>Asignado a:</strong> {{ $procesos['llenado']->usuario->name }}</p>
                    <p><strong>Estado:</strong> {{ ucfirst($procesos['llenado']->estado) }}</p>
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
            <p class="text-muted">⚠ Esperando que finalice el lavado...</p>
        @endif
    @endif

</div>
@endsection
