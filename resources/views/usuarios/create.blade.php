@extends('layouts.app-master')

@section('content')
    <div class="mt-3">
        <a href="{{ url()->previous() }}" class="btn btn-secondary">← Volver</a>
    </div><br>
    <h2>Crear nuevo usuario</h2>

    <form method="POST" action="{{ route('usuarios.store') }}">
        @csrf

        <div class="mb-3">
            <label>Nombre Completo</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Usuario</label>
            <input type="text" name="username" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Correo electrónico</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Contraseña</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Rol</label>
            <select name="role" class="form-control" required>
                <option value="administrador">Administrador</option>
                <option value="capturista">Capturista</option>
                <option value="extractor">Extractor</option>
                <option value="limpiador">Limpiador</option>
                <option value="llenador">Llenador</option>
            </select>
        </div>

        <button class="btn btn-primary">Crear usuario</button>
    </form>
@endsection

@if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: '¡Éxito!',
            text: "{{ session('success') }}",
            timer: 2500,
            showConfirmButton: false
        });
    </script>
@endif
