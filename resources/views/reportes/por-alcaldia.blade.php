@extends('layouts.app-master')

@section('content')
<div class="container py-4">
    <h3 class="mb-4 text-center">Reportes de la alcaldía: {{ $alcaldia->nombre }}</h3>

    @if ($reportes->isEmpty())
        <div class="alert alert-info">No hay reportes para esta alcaldía.</div>
    @else
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Descripción</th>
                    <th>Estado</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reportes as $reporte)
                    <tr>
                        <td>{{ $reporte->id }}</td>
                        <td>{{ $reporte->descripcion }}</td>
                        <td>{{ $reporte->estatus }}</td>
                        <td>{{ $reporte->created_at->format('d/m/Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $reportes->links() }}
    @endif

    <div class="mt-3">
        <a href="{{ url()->previous() }}" class="btn btn-secondary">← Volver</a>
    </div>
</div>
@endsection
