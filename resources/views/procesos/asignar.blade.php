@extends('layouts.app-master')

@section('content')
<div class="container">
    <h3>Flujo de procesos para reporte #{{ $reporte->id }}</h3>

    {{-- Mensajes --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    @php
        // Reindexar procesos por tipo
        $procesos = $reporte->procesos->keyBy('tipo');
    @endphp

    {{-- Paso 1: Vaciado --}}
    <div class="card mb-3">
        <div class="card-header">1️⃣ Vaciado</div>
        <div class="card-body">
            @if(isset($procesos['vaciado']))
                <p><strong>Asignado a:</strong> {{ $procesos['vaciado']->usuario->name }}</p>
                <p><strong>Estado:</strong> {{ ucfirst($procesos['vaciado']->estado) }}</p>
            @else
                <form action="{{ route('procesos.asignarProceso') }}" method="POST">
                    @csrf
                    <input type="hidden" name="reporte_id" value="{{ $reporte->id }}">
                    <input type="hidden" name="tipo" value="vaciado">

                    <div class="mb-2">
                        <label>Asignar a extractor:</label>
                        <select name="user_id" class="form-control" required>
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

    {{-- Paso 2: Lavado --}}
    <div class="card mb-3">
        <div class="card-header">2️⃣ Lavado</div>
        <div class="card-body">
            @if(!isset($procesos['vaciado']) || $procesos['vaciado']->estado != 'finalizado')
                <p class="text-muted">⚠ Esperando que finalice el vaciado...</p>
            @elseif(isset($procesos['lavado']))
                <p><strong>Asignado a:</strong> {{ $procesos['lavado']->usuario->name }}</p>
                <p><strong>Estado:</strong> {{ ucfirst($procesos['lavado']->estado) }}</p>
            @else
                <form action="{{ route('procesos.asignarProceso') }}" method="POST">
                    @csrf
                    <input type="hidden" name="reporte_id" value="{{ $reporte->id }}">
                    <input type="hidden" name="tipo" value="lavado">

                    <div class="mb-2">
                        <label>Asignar a limpieza:</label>
                        <select name="user_id" class="form-control" required>
                            @foreach($limpiadores as $u)
                                <option value="{{ $u->id }}">{{ $u->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button class="btn btn-primary">Asignar</button>
                </form>
            @endif
        </div>
    </div>

    {{-- Paso 3: Llenado --}}
    <div class="card mb-3">
        <div class="card-header">3️⃣ Llenado</div>
        <div class="card-body">
            @if(!isset($procesos['lavado']) || $procesos['lavado']->estado != 'finalizado')
                <p class="text-muted">⚠ Esperando que finalice el lavado...</p>
            @elseif(isset($procesos['llenado']))
                <p><strong>Asignado a:</strong> {{ $procesos['llenado']->usuario->name }}</p>
                <p><strong>Estado:</strong> {{ ucfirst($procesos['llenado']->estado) }}</p>
            @else
                <form action="{{ route('procesos.asignarProceso') }}" method="POST">
                    @csrf
                    <input type="hidden" name="reporte_id" value="{{ $reporte->id }}">
                    <input type="hidden" name="tipo" value="llenado">

                    <div class="mb-2">
                        <label>Asignar a llenado:</label>
                        <select name="user_id" class="form-control" required>
                            @foreach($llenadores as $u)
                                <option value="{{ $u->id }}">{{ $u->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button class="btn btn-primary">Asignar</button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
