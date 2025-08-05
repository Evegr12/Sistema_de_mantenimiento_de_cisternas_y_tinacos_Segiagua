@extends('layouts.app-master')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Gestión de permisos por usuario</h2>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Rol</th>
                <th>Permisos</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($usuarios as $usuario)
                <tr>
                    <td>{{ $usuario->name }}</td>
                    <td>{{ $usuario->email }}</td>
                    <td>{{ $usuario->role }}</td>
                    <td>
                        <form action="{{ route('admin.permisos.update', $usuario->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="d-flex flex-column">
                                @foreach ($permisos as $permiso)
                                    <label>
                                        <input type="checkbox" name="permissions[]" value="{{ $permiso->id }}"
                                            {{ $usuario->permissions->contains($permiso->id) ? 'checked' : '' }}>
                                        {{ $permiso->name }}
                                    </label>
                                @endforeach
                            </div>
                    </td>
                    <td>
                            <button type="submit" class="btn btn-primary btn-sm">Actualizar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
