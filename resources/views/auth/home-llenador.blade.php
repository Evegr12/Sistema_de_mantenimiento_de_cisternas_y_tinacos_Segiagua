@extends('layouts.app-master')

@section('content')
    <h2>¡Bienvenido, {{ auth()->user()->name ?? auth()->user()->username }}!</h2>
    <p>Rol: <b>{{ auth()->user()->role }}</b></p>

    <h4>Procesos asignados de llenado</h4>

    @if($procesos->count())
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID Reporte</th>
                    <th>Solicitante</th>
                    <th>Dirección</th>
                    <th>Estado Lavado</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                @foreach($procesos as $proceso)
                    <tr>
                        <td>{{ $proceso->reporte->id }}</td>
                        <td>{{ $proceso->reporte->nombre_solicitante }}</td>
                        <td>{{ $proceso->alcaldia_nombre }}, {{ $proceso->colonia_nombre ?? 'Sin colonia' }}</td>
                        <td>
                            @if($proceso->completado)
                                <span class="badge bg-success">Llenado realizado</span>
                            @else
                                <span class="badge bg-warning">Pendiente</span>
                            @endif
                        </td>
                        <td>
                            @if(!$proceso->completado)
                                <form action="{{ route('llenador.marcarLlenado', $proceso->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-primary btn-sm">Marcar llenado completado</button>
                                </form>
                            @else
                                <span class="text-muted">Completado</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $procesos->links() }}
    @else
        <p>No tienes procesos de llenado asignados.</p>
    @endif
@endsection
