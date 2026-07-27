@extends('layouts.app-master')
@section('content')
<a href="{{ $back }}">
    <img src="{{ asset('assets/img/volver-atras.png') }}" width="35" height="35" alt="Volver">
</a>
<div class="container mt-4" style="max-width: 900px;">
    <h5 class="mb-3">Editar Reporte:  {{ $reporte->folio }} </h5>

    {{-- 👇 aquí le agregamos la clase form-confirm --}}
    <form method="POST" action="{{ route('reportes.update', $reporte->id) }}" class="form-confirm" data-message="¿Quieres guardar los cambios del reporte?">
        @csrf
        @method('PUT')
        {{-- Datos del solicitante --}} 
        <div class="row g-2 mb-3"> <div class="col-md-6">
            <h6>Datos del solicitante</h6><br> 
            <label class="form-label">Nombre del Solicitante</label> 
            <input type="text" name="nombre_solicitante" value="{{ old('nombre_solicitante', $reporte->nombre_solicitante) }}" class="form-control" required> 
        </div> 
        <div class="col-md-6"> 
            <label for="numero_celular" class="form-label">Número de Celular</label> 
            <input type="text" name="num_cel" value="{{ old('num_cel', $reporte->num_cel) }}" class="form-control" id="numero_celular" required> 
        </div> <br>
        {{-- Contactos --}}
        <div class="row g-2 mb-3"> 
            <h6>Contactos</h6> 
            <div class="col-md-6"> 
                <label class="form-label">1er Contacto</label> 
                <input type="text" name="nombre_1ercontacto" value="{{ old('nombre_1ercontacto', $reporte->nombre_1ercontacto) }}" class="form-control"> 
            </div>
            <div class="col-md-6"> 
                <label class="form-label">Teléfono 1er Contacto</label> 
                <input type="text" name="num_cel_1ercontacto" value="{{ old('num_cel_1ercontacto', $reporte->num_cel_1ercontacto) }}" class="form-control"> 
            </div>  
        </div> 
        <div class="row g-2 mb-3"> 
            <div class="col-md-6"> <label class="form-label">2do Contacto</label> 
                <input type="text" name="nombre_2docontacto" value="{{ old('nombre_2docontacto', $reporte->nombre_2docontacto) }}" class="form-control"> 
            </div> 
            <div class="col-md-6"> 
                <label class="form-label">Teléfono 2do Contacto</label> 
                <input type="text" name="num_cel_2docontacto" value="{{ old('num_cel_2docontacto', $reporte->num_cel_2docontacto) }}" class="form-control"> 
            </div> <br> 
            {{-- Dirección --}} 
            <div class="row g-2 mb-3"> 
                <h6>Dirección</h6>
                <div class="col-md-4"> 
                    <label class="form-label">Tipo de Lugar</label> 
                    <select name="tipo_lugar" class="form-select" required> 
                        @foreach(['casa', 'condominio', 'edificio', 'escuela'] as $tipo) 
                            <option value="{{ $tipo }}" {{ $reporte->tipo_lugar === $tipo ? 'selected' : '' }}>{{ ucfirst($tipo) }}</option>
                         @endforeach 
                    </select> 
                </div>
                <div class="col-md-4"> 
                    <label class="form-label">Alcaldía</label> 
                    <select name="alcaldia_id" id="alcaldia" class="form-select" required> 
                        @foreach($alcaldias as $a) 
                            <option value="{{ $a->id }}" {{ $reporte->alcaldia_id == $a->id ? 'selected' : '' }}>{{ $a->nombre }}</option> 
                        @endforeach 
                    </select> 
                </div> 
                <div class="col-md-4"> 
                    <label for="colonia">Colonia</label> 
                    <select name="colonia" id="colonia" class="form-control"> 
                        @foreach($colonias as $colonia) 
                            <option value="{{ $colonia->nombre }}" {{ $reporte->colonia === $colonia->nombre ? 'selected' : '' }}> {{ $colonia->nombre }} </option> 
                        @endforeach 
                    </select> 
                </div>
            </div> 
            <div class="row g-2 mb-3"> 
                <div class="col-md-4"> 
                    <label class="form-label">Código Postal</label> 
                    <input type="text" name="codigo_postal" value="{{ old('codigo_postal', $reporte->codigo_postal) }}" class="form-control" required> 
                </div> 
                <div class="col-md-4"> 
                    <label class="form-label">Calle</label> 
                    <input type="text" name="calle" value="{{ old('calle', $reporte->calle) }}" class="form-control" required> 
                </div> 
                <div class="col-md-2"> 
                    <label class="form-label">Número Ext.</label> 
                    <input type="text" name="num_ext" value="{{ old('num_ext', $reporte->num_ext) }}" class="form-control" required> 
                </div> <div class="col-md-2"> 
                    <label class="form-label">Número Int.</label> 
                    <input type="text" name="num_int" value="{{ old('num_int', $reporte->num_int) }}" class="form-control"> 
                </div> 
            </div> <br> 
            {{-- Servicios requeridos --}} 
            <div class="mb-3"> 
                <h6>Servicios requeridos</h6> 
                <label class="form-label">Servicios</label> 
                <div class="form-check form-check-inline"> 
                    <input class="form-check-input" type="checkbox" name="extraccion" value="1" {{ $reporte->extraccion ? 'checked' : '' }}> 
                    <label class="form-check-label">Extracción</label> </div> <div class="form-check form-check-inline"> 
                        <input class="form-check-input" type="checkbox" name="lavado" value="1" {{ $reporte->lavado ? 'checked' : '' }}>
                        <label class="form-check-label">Lavado</label>
                </div> 
                <div class="form-check form-check-inline"> 
                    <input class="form-check-input" type="checkbox" name="llenado" value="1" {{ $reporte->llenado ? 'checked' : '' }}> 
                    <label class="form-check-label">Llenado</label> 
                </div> 
            </div> <br> 
            {{-- Capacidades --}} 
            <div class="row g-2 mb-3"> 
                <h6>Tinacos y cisternas</h6>
                <div class="col-md-3"> 
                    <label class="form-label"># Tinacos</label> 
                    <input type="number" name="num_tinacos" value="{{ old('num_tinacos', $reporte->num_tinacos) }}" class="form-control"> 
                </div> 
                <div class="col-md-3"> 
                    <label class="form-label">Capacidad Tinacos (L)</label> 
                    <input type="number" name="capacidad_tinacos" value="{{ old('capacidad_tinacos', $reporte->capacidad_tinacos) }}" class="form-control"> 
                </div> 
                <div class="col-md-3"> 
                    <label class="form-label"># Cisternas</label> 
                    <input type="number" name="num_cisternas" value="{{ old('num_cisternas', $reporte->num_cisternas) }}" class="form-control"> 
                </div> 
                <div class="col-md-3"> 
                    <label class="form-label">Capacidad Cisternas (L)</label> 
                    <input type="number" name="capacidad_cisternas" value="{{ old('capacidad_cisternas', $reporte->capacidad_cisternas) }}" class="form-control"> 
                </div> 
            </div> <br> 
            {{-- Descripción --}} 
            <div class="mb-4"> 
                <h6>Descripción</h6> 
                <label class="form-label">Descripción Adicional</label> 
                <textarea name="descripcion" class="form-control" rows="3">{{ old('descripcion', $reporte->descripcion) }}</textarea> 
            </div> 
            <div class="text-end">
                {{-- Guardar --}}
                <button type="submit" 
                        class="btn btn-primary" 
                        data-bs-toggle="tooltip" 
                        data-bs-placement="top" 
                        title="Guardar cambios">
                    <i class="fas fa-save"></i> Guardar
                </button>

                {{-- Cancelar --}}
                <a href="{{ $back ?? route('reportes.index') }}" 
                class="btn btn-secondary" 
                data-bs-toggle="tooltip" 
                data-bs-placement="top" 
                title="Cancelar y volver">
                    <i class="fas fa-times"></i> Cancelar
                </a>
            </div>
    </form>
</div>

{{-- Script para cargar colonias --}}
<script>
    document.getElementById('alcaldia').addEventListener('change', function () {
        const alcaldiaId = this.value;
        const coloniaSelect = document.getElementById('colonia');
        coloniaSelect.innerHTML = '<option value="">Cargando colonias...</option>';

        if (alcaldiaId) {
            fetch(`/colonias/${alcaldiaId}`)
                .then(response => response.json())
                .then(data => {
                    coloniaSelect.innerHTML = '<option value="">Seleccione una colonia</option>';
                    data.forEach(colonia => {
                        const option = document.createElement('option');
                        option.value = colonia.nombre; 
                        option.textContent = colonia.nombre;
                        option.setAttribute('codigo_postal', colonia.codigo_postal);
                        coloniaSelect.appendChild(option);
                    });
                });
        } else {
            coloniaSelect.innerHTML = '<option value="">Seleccione una colonia</option>';
        }
    });

    document.getElementById('colonia').addEventListener('change', function () {
        const selectedOption = this.options[this.selectedIndex];
        const cp = selectedOption.getAttribute('codigo_postal');
        document.getElementById('codigo_postal').value = cp || '';
    });
</script>
@endsection

@section('scripts')
    {{-- Importar SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.form-confirm').forEach(form => {
                let tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
                tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
             })
                form.addEventListener('submit', function (e) {
                    e.preventDefault();

                    let message = this.dataset.message || "¿Estás seguro de continuar?";

                    Swal.fire({
                        title: 'Confirmar acción',
                        text: message,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Sí, guardar',
                        cancelButtonText: 'Cancelar'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit(); // 👈 ahora sí se envía
                        }
                    });
                });
            });

            // Mensaje de éxito si viene de sesión
            @if(session('success'))
                Swal.fire({
                    title: '¡Guardado!',
                    text: '{{ session("success") }}',
                    icon: 'success',
                    confirmButtonText: 'OK'
                });
            @endif
        });
    </script>
@endsection

