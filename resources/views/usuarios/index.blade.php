@extends('layouts.app-master')

@section('content')
<div class="mt-3">
    <a href="{{ route('admin.home') }}" ><img src="{{ asset('assets/img/volver-atras.png') }}" width="35" height="35" alt=""></a>
</div>
    <br><h2>Usuarios registrados</h2>

    <a href="{{ route('usuarios.create') }}" class="btn btn-primary mb-3">Crear usuario</a>

    @if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    title: 'Éxito',
                    text: "{{ session('success') }}",
                    icon: 'success',
                    confirmButtonText: 'Aceptar'
                });
            });
        </script>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Email</th>
                <th>Rol</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($usuarios as $usuario)
                <tr>
                    <td>{{ $usuario->name }}</td>
                    <td>{{ $usuario->email }}</td>
                    <td>{{ $usuario->role }}</td>
                    <td>
                        @if($usuario->activate)
                            <span class="badge bg-success">Activo</span>
                        @else
                            <span class="badge bg-secondary">Inactivo</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('usuarios.edit', $usuario->id) }}" class="btn btn-sm btn-warning">Editar</a>

                        @if($usuario->activate)
                            {{-- Botón para desactivar --}}
                            <form action="{{ route('usuarios.destroy', $usuario->id) }}" method="POST" class="d-inline form-confirm" data-message="¿Estás seguro de desactivar este usuario?">
                                @csrf
                                @method('PUT')
                                <button class="btn btn-sm btn-danger">Desactivar</button>
                            </form>
                        @else
                            {{-- Botón para activar --}}
                            <form action="{{ route('usuarios.activate', $usuario->id) }}" method="POST" class="d-inline form-confirm" data-message="¿Estás seguro de activar este usuario?">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-sm btn-success">Activar</button>
                            </form>
                        @endif 
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.form-confirm').forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                let message = this.dataset.message || "¿Estás seguro?";
                
                Swal.fire({
                    title: 'Confirmar acción',
                    text: message,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Sí, continuar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.submit();
                    }
                });
            });
        });
    });
</script>
@endsection
