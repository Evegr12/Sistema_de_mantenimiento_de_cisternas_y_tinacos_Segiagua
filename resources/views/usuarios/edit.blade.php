@extends('layouts.app-master')

@section('content')
    <a href="{{ $back }}">
        <img src="{{ asset('assets/img/volver-atras.png') }}" width="35" height="35" alt="Volver">
    </a><br>
    <h2>Editar usuario</h2>

    <form method="POST" action="{{ route('usuarios.update', $user->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nombre</label>
            <input type="text" name="name" value="{{ $user->name }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Usuario</label>
            <input type="text" name="username" value="{{ $user->username }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Correo electrónico</label>
            <input type="email" name="email" value="{{ $user->email }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Rol</label>
            <select name="role" class="form-control" required>
                <option value="administrador" {{ $user->role == 'administrador' ? 'selected' : '' }}>Administrador</option>
                <option value="capturista" {{ $user->role == 'capturista' ? 'selected' : '' }}>Capturista</option>
                <option value="extractor" {{ $user->role == 'extractor' ? 'selected' : '' }}>Extractor</option>
                <option value="limpiador" {{ $user->role == 'limpiador' ? 'selected' : '' }}>Limpiador</option>
                <option value="llenador" {{ $user->role == 'llenador' ? 'selected' : '' }}>Llenador</option>
            </select>
        </div>

        <button class="btn btn-primary">Actualizar</button>
    </form>
@endsection
