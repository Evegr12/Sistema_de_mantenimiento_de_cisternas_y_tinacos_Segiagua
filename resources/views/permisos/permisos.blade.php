@extends('layouts.app-master')

@section('content')
<div class="mt-3">
    <a href="{{ route('admin.home') }}" ><img src="{{ asset('assets/img/volver-atras.png') }}" width="35" height="35" alt=""></a><br>
</div>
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
                        <form action="{{ route('admin.permisos.update', $usuario->id) }}" 
                              method="POST" 
                              class="form-permisos">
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

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            document.querySelectorAll('.form-permisos').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault(); // Detener envío

                    Swal.fire({
                        title: '¿Actualizar permisos?',
                        text: "Se guardarán los cambios realizados",
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Sí, actualizar',
                        cancelButtonText: 'Cancelar'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit(); // ahora sí envía
                        }
                    });
                });
            });

            // Mostrar mensaje de éxito si existe en sesión
            @if(session('success'))
                Swal.fire({
                    title: '¡Actualizado!',
                    text: '{{ session("success") }}',
                    icon: 'success',
                    confirmButtonText: 'OK'
                });
            @endif
        });
    </script>
@endsection
