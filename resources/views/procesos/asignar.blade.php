@extends('layouts.app-master')

@section('content')
<div class="mt-3">
    <a href="resources/views/auth.home-admin.blade.php" ><img src="{{ asset('assets/img/volver-atras.png') }}" width="35" height="35" alt=""></a><br><br>
</div>
<div class="container">
    <h4>Asignar procesos al reporte #{{ $reporte->folio }}</h4>

    @php
        $procesos = $reporte->procesos->keyBy('tipo');

        $procesoVaciado = $procesos->get('vaciado');
        $procesoLavado  = $procesos->get('lavado');
        $procesoLlenado = $procesos->get('llenado');
        
        $requiereVaciado = $reporte->extraccion;
        $requiereLavado  = $reporte->lavado;
        $requiereLlenado = $reporte->llenado;
    @endphp

    <center>
    {{-- =======================
         Proceso: Vaciado
    ======================== --}}
    @if($requiereVaciado || ($procesoVaciado && $procesoVaciado->estado === 'cancelado'))
    
    <div class="card mb-4" style="max-width: 350px; display:inline-grid; gap:10px; padding:5px; margin:5px; flex:1 1 450px;">
        <div class="card-header bg-primary text-white">
            Proceso de Vaciado
        </div>
        <div class="card-body">

            @if($procesoVaciado && $procesoVaciado->usuario)
                <p><strong>Asignado a:</strong> {{ $procesoVaciado->usuario->name }}</p>
                <p><strong>Fecha de asignación:</strong> {{ $procesoVaciado->fecha_hora_asignacion }}</p>
                <p><strong>Fecha de finalización:</strong> {{ $procesoVaciado->fecha_hora_finalizacion }}</p>
            @endif

            @if($procesoVaciado && ($procesoVaciado->placa_pipa || $procesoVaciado->metros_manguera || $procesoVaciado->observaciones))
                <hr>
                <p><strong>Placa de la pipa:</strong> {{ $procesoVaciado->placa_pipa ?? 'No registrado' }}</p>
                <p><strong>Metros de manguera usados:</strong> {{ $procesoVaciado->metros_manguera ?? 'No registrado' }}</p>
                <p><strong>Observaciones:</strong> {{ $procesoVaciado->observaciones ?? 'Sin observaciones' }}</p>
            @endif

            {{-- Badges --}}
            @if($procesoVaciado)
                @if ($procesoVaciado->estado === 'completado')
                    <p class="text-success">✅ Proceso completado</p>
                @elseif ($procesoVaciado->estado === 'en_proceso')
                    <p class="text-warning">⚠️ Proceso en curso</p>
                @elseif ($procesoVaciado->estado === 'pendiente')
                    <p class="text-danger">❗ Proceso no iniciado</p>
                @elseif ($procesoVaciado->estado === 'cancelado')
                    <p class="text-danger">🚫 Proceso cancelado</p>
                @else
                    <p class="text-danger">❌ Proceso incompleto</p>
                @endif
            @endif

            @if((!$procesoVaciado || !$procesoVaciado->usuario) && (!$procesoVaciado || $procesoVaciado->estado !== 'cancelado'))
                {{-- Formulario de asignar --}}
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

            {{-- Cancelar / Reactivar --}}
            @if($procesoVaciado)
                @if($procesoVaciado->estado !== 'completado' && $procesoVaciado->estado !== 'cancelado')
                    <form action="{{ route('procesos.cancelar', $procesoVaciado->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('¿Seguro que deseas cancelar este proceso?')">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-danger btn-sm">Cancelar proceso</button>
                    </form>
                @elseif($procesoVaciado->estado === 'cancelado')
                    <form action="{{ route('procesos.reactivar', $procesoVaciado->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('¿Desea reactivar este proceso?')">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-info btn-sm">Reactivar proceso</button>
                    </form>
                @endif
            @endif
        </div>
    </div>
    @endif

    {{-- =======================
         Proceso: Lavado
    ======================== --}}
    @if($requiereLavado || ($procesoLavado && $procesoLavado->estado === 'cancelado'))
        @php
            $previoLavadoListo = !$requiereVaciado 
                || ($procesoVaciado && in_array($procesoVaciado->estado, ['completado','cancelado']));
        @endphp

        @if($previoLavadoListo || ($procesoLavado && $procesoLavado->estado === 'cancelado'))
            <div class="card mb-4" style="max-width: 350px; display:inline-grid; gap:10px; padding:5px; margin:5px; flex:1 1 350px;">
                <div class="card-header bg-success text-white">
                    Proceso de Lavado
                </div>
                <div class="card-body">

                    @if($procesoLavado && $procesoLavado->usuario)
                        <p><strong>Asignado a:</strong> {{ $procesoLavado->usuario->name }}</p>
                        <p><strong>Fecha de asignación:</strong> {{ $procesoLavado->fecha_hora_asignacion }}</p>
                        <p><strong>Fecha de finalización:</strong> {{ $procesoLavado->fecha_hora_finalizacion }}</p>
                    @endif

                    @if($procesoLavado && ($procesoLavado->placa_pipa || $procesoLavado->metros_manguera || $procesoLavado->observaciones))
                        <hr>
                        <p><strong>Placa de la pipa:</strong> {{ $procesoLavado->placa_pipa ?? 'No registrado' }}</p>
                        <p><strong>Metros de manguera usados:</strong> {{ $procesoLavado->metros_manguera ?? 'No registrado' }}</p>
                        <p><strong>Observaciones:</strong> {{ $procesoLavado->observaciones ?? 'Sin observaciones' }}</p>
                    @endif

                    @if($procesoLavado)
                        @if ($procesoLavado->estado === 'completado')
                            <p class="text-success">✅ Proceso completado</p>
                        @elseif ($procesoLavado->estado === 'en_proceso')
                            <p class="text-warning">⚠️ Proceso en curso</p>
                        @elseif ($procesoLavado->estado === 'pendiente')
                            <p class="text-danger">❗ Proceso no iniciado
                        @elseif ($procesoLavado->estado === 'cancelado')
                            <p class="text-danger">🚫 Proceso cancelado</p>
                        @endif
                    @endif

                    {{-- Formulario de asignar --}}
                    @if((!$procesoLavado || !$procesoLavado->usuario) && (!$procesoLavado || $procesoLavado->estado !== 'cancelado'))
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

                    {{-- Cancelar / Reactivar --}}
                    @if($procesoLavado)
                        @if($procesoLavado->estado !== 'completado' && $procesoLavado->estado !== 'cancelado')
                            <form action="{{ route('procesos.cancelar', $procesoLavado->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('¿Seguro que deseas cancelar este proceso?')">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="btn btn-danger btn-sm">Cancelar proceso</button>
                            </form>
                        @elseif($procesoLavado->estado === 'cancelado')
                            <form action="{{ route('procesos.reactivar', $procesoLavado->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('¿Desea reactivar este proceso?')">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="btn btn-info btn-sm">Reactivar proceso</button>
                            </form>
                        @endif
                    @endif
                </div>
            </div>
        @else
            <p class="text-muted">⚠ Esperando que finalice el vaciado...</p>
        @endif
    @endif

    {{-- =======================
         Proceso: Llenado
    ======================== --}}
    @if($requiereLlenado || ($procesoLlenado && $procesoLlenado->estado === 'cancelado'))
        @php
            $previoCompletado = false;
            if ($requiereLavado) {
                $previoCompletado = $procesoLavado && in_array($procesoLavado->estado, ['completado','cancelado']);
            } elseif ($requiereVaciado) {
                $previoCompletado = $procesoVaciado && in_array($procesoVaciado->estado, ['completado','cancelado']);
            } else {
                $previoCompletado = true;
            }
        @endphp

        @if($previoCompletado || ($procesoLlenado && $procesoLlenado->estado === 'cancelado'))
            <div class="card mb-4" style="max-width: 350px; display:inline-grid; padding:5px; margin:5px; flex:1 1 350px;">
                <div class="card-header bg-warning">
                    Proceso de Llenado
                </div>
                <div class="card-body">

                    @if($procesoLlenado && $procesoLlenado->usuario)
                        <p><strong>Asignado a:</strong> {{ $procesoLlenado->usuario->name }}</p>
                        <p><strong>Fecha de asignación:</strong> {{ $procesoLlenado->fecha_hora_asignacion }}</p>
                        <p><strong>Fecha de finalización:</strong> {{ $procesoLlenado->fecha_hora_finalizacion }}</p>
                    @endif

                    @if($procesoLlenado && ($procesoLlenado->placa_pipa || $procesoLlenado->metros_manguera || $procesoLlenado->observaciones))
                        <hr>
                        <p><strong>Placa de la pipa:</strong> {{ $procesoLlenado->placa_pipa ?? 'No registrado' }}</p>
                        <p><strong>Metros de manguera usados:</strong> {{ $procesoLlenado->metros_manguera ?? 'No registrado' }}</p>
                        <p><strong>Observaciones:</strong> {{ $procesoLlenado->observaciones ?? 'Sin observaciones' }}</p>
                    @endif

                    @if($procesoLlenado)
                        @if ($procesoLlenado->estado === 'completado')
                            <p class="text-success">✅ Proceso completado</p>
                        @elseif ($procesoLlenado->estado === 'en_proceso')
                            <p class="text-warning">⚠️ Proceso en curso</p>
                        @elseif ($procesoLlenado->estado === 'pendiente')
                            <p class="text-danger">❗ Proceso no iniciado</p>
                        @elseif ($procesoLlenado->estado === 'cancelado')
                            <p class="text-danger">🚫 Proceso cancelado</p>
                        @endif
                    @endif

                    {{-- Formulario de asignar --}}
                    @if((!$procesoLlenado || !$procesoLlenado->usuario) && (!$procesoLlenado || $procesoLlenado->estado !== 'cancelado'))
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

                    {{-- Cancelar / Reactivar --}}
                    @if($procesoLlenado)
                        @if($procesoLlenado->estado !== 'completado' && $procesoLlenado->estado !== 'cancelado')
                            <form action="{{ route('procesos.cancelar', $procesoLlenado->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('¿Seguro que deseas cancelar este proceso?')">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="btn btn-danger btn-sm">Cancelar proceso</button>
                            </form>
                        @elseif($procesoLlenado->estado === 'cancelado')
                            <form action="{{ route('procesos.reactivar', $procesoLlenado->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('¿Desea reactivar este proceso?')">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="btn btn-info btn-sm">Reactivar proceso</button>
                            </form>
                        @endif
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
    </center>
</div>
@endsection
@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Reemplazar confirmaciones de formulario
        document.querySelectorAll('form').forEach(form => {
            if(form.hasAttribute('onsubmit')){
                const message = form.getAttribute('onsubmit').match(/'([^']+)'/)[1];
                form.removeAttribute('onsubmit');
                
                form.addEventListener('submit', function (e) {
                    e.preventDefault();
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
                        if(result.isConfirmed){
                            form.submit();
                        }
                    });
                });
            }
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


