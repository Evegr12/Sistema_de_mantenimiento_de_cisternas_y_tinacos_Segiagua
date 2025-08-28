@extends('layouts.app-master')

@section('content')
    <h2 class="mb-4">¡Bienvenido!</h2>
    <div class="mb-4">
        <p>
            <strong>Rol:</strong> {{ auth()->user()->role }} <br>
            <strong>{{ auth()->user()->name ?? auth()->user()->username }}</strong>
        </p>
    </div><br>
    <h5 class="mt-4">Procesos asignados de extracción (vaciado)</h5>

    @if($procesos->count())
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Reporte</th>
                        <th>Solicitante</th>
                        <th>Dirección</th>
                        <th>Estado extracción</th>
                        <th class="text-center">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($procesos as $proceso)
                        <tr>

                            <td>{{ $proceso->reporte->folio }}</td>
                            <td>{{ $proceso->reporte->nombre_solicitante }}</td>
                            <td>{{ $proceso->alcaldia_nombre }}, {{ $proceso->colonia_nombre }}</td>
                            <td>
                                @if($proceso->estado === 'completado')
                                    <span class="badge bg-success">Completado</span>
                                @elseif($proceso->estado === 'cancelado')
                                    <span class="badge bg-danger">Cancelado</span>
                                @else
                                    <span class="badge bg-warning text-dark">Pendiente</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($proceso->estado === 'pendiente' || $proceso->estado === 'en_proceso')
                                    <!-- Botón para abrir modal -->
                                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#finalizarModal{{ $proceso->id }}">
                                        Finalizar extracción
                                    </button>

                                    <!-- Modal -->
                                    <div class="modal fade" id="finalizarModal{{ $proceso->id }}" tabindex="-1" aria-labelledby="finalizarModalLabel{{ $proceso->id }}" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form action="{{ route('extractor.marcarExtraccion', $proceso->id) }}" method="POST">
                                                    @csrf
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">
                                                            Finalizar extracción - Reporte #{{ $proceso->reporte->id }}
                                                        </h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label">Placa de la pipa</label>
                                                            <input type="text" name="placa_pipa" class="form-control" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Metros de manguera usados</label>
                                                            <input type="number" name="metros_manguera" class="form-control" min="1" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Observaciones</label>
                                                            <textarea name="observaciones" class="form-control" rows="3"></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                        <button type="submit" class="btn btn-success">Finalizar</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @elseif($proceso->estado === 'completado' || $proceso->estado === 'en_proceso')
                                    <!-- Botón para ver detalles -->
                                    <a href="{{ route('procesos.show', $proceso->id) }}" class="btn btn-outline-info btn-sm">
                                        Ver detalles
                                    </a>
                                @elseif($proceso->estado === 'cancelado')
                                    <span class="text-danger">Este proceso fue cancelado</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $procesos->links() }}
        </div>
    @else
        <div class="alert alert-info mt-3">No tienes procesos de extracción asignados.</div>
    @endif
@endsection
