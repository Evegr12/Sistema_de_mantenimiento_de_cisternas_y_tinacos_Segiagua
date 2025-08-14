@extends('layouts.app-master')
@section('content')
    <h2>¡Bienvenido!</h2>
    @auth
        <p>
            Role: <b>{{ auth()->user()->role }}</b><br>
            Usuario: <b>{{ auth()->user()->name ?? auth()->user()->username }}</b><br>
        </p>

        <div class="d-flex justify-content-center gap-4 flex-wrap mb-5">
            {{-- Botón para crear un nuevo reporte --}}
            <a href="{{ route('reportes.create') }}" class="btn btn-outline-warning">
                Crear reporte
            </a>

            {{-- Botón para ver todos los reportes del capturista --}}
            <a href="{{ route('reportes.index') }}" class="btn btn-outline-primary">
                Ver mis reportes
            </a>
        </div>
    @endauth
        {{-- Resumen de últimos reportes --}}
        <h4>Últimos reportes creados</h4>
        @if(isset($ultimosReportes) && $ultimosReportes->count())
            <ul class="list-group mb-4">
                @foreach($ultimosReportes as $reporte)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <strong>Folio: {{ $reporte->folio }}</strong><br>
                            <span>Solicitante: {{ $reporte->nombre_solicitante }}</span>
                        </div>
                        <small class="text-muted">{{ $reporte->created_at->format('d/m/Y H:i') }}</small>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="text-muted">Aún no has creado ningún reporte.</p>
        @endif
    @guest
        <p>Para ver el contenido <a href="/login">inicia sesión</a></p>
    @endguest
@endsection
