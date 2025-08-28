@extends('layouts.app-master')

@section('content')
<a href="{{ $back ?? route('reportes.index') }}">
    <img src="{{ asset('assets/img/volver-atras.png') }}" width="35" height="35" alt="Volver">
</a>

<div class="container mt-4" style="max-width: 900px;">
    <h2 class="mb-4">Crear Reporte</h2>

    <form method="POST" action="{{ route('reportes.store') }}">
        @csrf

        {{-- Captura --}}
        <div class="card mb-3">
            <div class="card-header fw-bold">Datos del Capturista</div>
            <div class="card-body row g-3">
                <div class="col-md-6">
                    <label for="organismo" class="form-label">Organismo</label>
                    <input type="text" name="organismo" class="form-control" value="SACMEX" readonly required>
                    <input type="hidden" name="organismo" value="SACMEX">
                </div>
                <div class="col-md-6">
                    <label for="user_id" class="form-label">Nombre del capturista</label>
                    <input type="text" name="user_id" class="form-control" value="{{ $user->name }}" readonly required>
                </div>
            </div>
        </div>

        {{-- Solicitante --}}
        <div class="card mb-3">
            <div class="card-header fw-bold">Solicitante</div>
            <div class="card-body row g-3">
                <div class="col-md-6">
                    <label for="nombre_solicitante" class="form-label">Nombre</label>
                    <input type="text" name="nombre_solicitante" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label for="num_cel" class="form-label">Número de celular</label>
                    <input type="tel" name="num_cel" class="form-control" required>
                </div>
            </div>
        </div>

        {{-- Contactos adicionales --}}
        <div class="card mb-3">
            <div class="card-header fw-bold">Contactos Adicionales</div>
            <div class="card-body row g-3">
                <div class="col-md-6">
                    <label for="nombre_1ercontacto" class="form-label">Nombre del 1er contacto</label>
                    <input type="text" name="nombre_1ercontacto" class="form-control">
                </div>
                <div class="col-md-6">
                    <label for="num_cel_1ercontacto" class="form-label">Número de celular</label>
                    <input type="tel" name="num_cel_1ercontacto" class="form-control">
                </div>
                <div class="col-md-6">
                    <label for="nombre_2docontacto" class="form-label">Nombre del 2do contacto</label>
                    <input type="text" name="nombre_2docontacto" class="form-control">
                </div>
                <div class="col-md-6">
                    <label for="num_cel_2docontacto" class="form-label">Número de celular</label>
                    <input type="tel" name="num_cel_2docontacto" class="form-control">
                </div>
            </div>
        </div>

        {{-- Dirección --}}
        <div class="card mb-3">
            <div class="card-header fw-bold">Dirección</div>
            <div class="card-body row g-3">
                <div class="col-md-4">
                    <label for="tipo_lugar" class="form-label">Tipo de lugar</label>
                    <select name="tipo_lugar" id="tipo_lugar" class="form-select">
                        <option value="casa">Casa</option>
                        <option value="condominio">Condominio</option>
                        <option value="edificio">Edificio</option>
                        <option value="escuela">Escuela</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="alcaldia_id" class="form-label">Alcaldía</label>
                    <select name="alcaldia_id" id="alcaldia" class="form-select" required>
                        <option value="">Seleccione una alcaldía</option>
                        @foreach($alcaldias as $alcaldia)
                            <option value="{{ $alcaldia->id }}">{{ $alcaldia->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="colonia" class="form-label">Colonia</label>
                    <select name="colonia" id="colonia" class="form-select">
                        <option value="">Seleccione una colonia</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label for="codigo_postal" class="form-label">Código Postal</label>
                    <input type="text" name="codigo_postal" id="codigo_postal" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label for="calle" class="form-label">Calle</label>
                    <input type="text" name="calle" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <label for="num_ext" class="form-label">No. Exterior</label>
                    <input type="text" name="num_ext" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <label for="num_int" class="form-label">No. Interior</label>
                    <input type="text" name="num_int" class="form-control">
                </div>
            </div>
        </div>

        {{-- Servicios --}}
        <div class="card mb-3">
            <div class="card-header fw-bold">Servicios Requeridos</div>
            <div class="card-body">
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="extraccion" id="extraccion" value="1">
                    <label class="form-check-label" for="extraccion">Extracción</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="lavado" id="lavado" value="1">
                    <label class="form-check-label" for="lavado">Lavado</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="llenado" id="llenado" value="1">
                    <label class="form-check-label" for="llenado">Llenado</label>
                </div>
            </div>
        </div>

        {{-- Tanques y Cisternas --}}
        <div class="card mb-3">
            <div class="card-header fw-bold">Tanques y Cisternas</div>
            <div class="card-body row g-3">
                <div class="col-md-3">
                    <label for="num_tinacos" class="form-label">Tinacos</label>
                    <input type="number" name="num_tinacos" class="form-control">
                </div>
                <div class="col-md-3">
                    <label for="capacidad_tinacos" class="form-label">Capacidad Tinacos (L)</label>
                    <input type="number" name="capacidad_tinacos" class="form-control">
                </div>
                <div class="col-md-3">
                    <label for="num_cisternas" class="form-label">Cisternas</label>
                    <input type="number" name="num_cisternas" class="form-control">
                </div>
                <div class="col-md-3">
                    <label for="capacidad_cisternas" class="form-label">Capacidad Cisternas (L)</label>
                    <input type="number" name="capacidad_cisternas" class="form-control">
                </div>
            </div>
        </div>

        {{-- Descripción --}}
        <div class="card mb-4">
            <div class="card-header fw-bold">Descripción Adicional</div>
            <div class="card-body">
                <label for="descripcion" class="form-label">Razón del reporte</label>
                <textarea name="descripcion" class="form-control" rows="3"></textarea>
            </div>
        </div>

        {{-- Botón --}}
        <div class="text-end">
            <button type="submit" class="btn btn-primary">Guardar Reporte</button>
        </div>
    </form>
</div>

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
                        option.value = colonia.id;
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if(session('success'))
        <script>
            Swal.fire({
                title: "¡Éxito!",
                text: "{{ session('success') }}",
                icon: "success",
                confirmButtonText: "Ok"
            });
        </script>
    @endif
@endsection




