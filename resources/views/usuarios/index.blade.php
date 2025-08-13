@extends('layouts.app-master')

@section('content')
    <h2>Usuarios registrados</h2>

    <a href="{{ route('usuarios.create') }}" class="btn btn-primary mb-3">Crear usuario</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Email</th>
                <th>Rol</th>
                <th>Acciones</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach($usuarios as $usuario)
                <tr>
                    <td>{{ $usuario->name }}</td>
                    <td>{{ $usuario->email }}</td>
                    <td>{{ $usuario->role }}</td>
                    <td>
                        <a href="{{ route('usuarios.edit', $usuario->id) }}" class="btn btn-sm btn-warning">Editar</a>

                        @if($usuario->activate)
                            {{-- Botón para desactivar --}}
                            <form action="{{ route('usuarios.destroy', $usuario->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('¿Estás seguro de desactivar este usuario?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Desactivar</button>
                            </form>
                        @else
                            {{-- Botón para activar --}}
                            <form action="{{ route('usuarios.activate', $usuario->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('¿Estás seguro de activar este usuario?')">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-sm btn-success">Activar</button>
                            </form>
                        @endif
                    </td>
                    <td>
                        @if($usuario->activate)
                            <span class="badge bg-success">Activo</span>
                        @else
                            <span class="badge bg-secondary">Inactivo</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="mt-3">
        <a href="{{ url()->previous() }}" class="btn btn-secondary">← Volver</a>
    </div>
@endsection
