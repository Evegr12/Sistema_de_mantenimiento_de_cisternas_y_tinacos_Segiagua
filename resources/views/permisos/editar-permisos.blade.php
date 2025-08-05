@extends('layouts.app-master')

@section('content')
<h2>Editar Permisos para {{ $user->name }}</h2>

<form action="{{ route('admin.permisos.update', $user->id) }}" method="POST">
    @csrf
    @method('PUT')

    @foreach($permisos as $permiso)
        <div>
            <input type="checkbox" name="permissions[]" value="{{ $permiso->id }}"
                {{ $user->permissions->contains($permiso->id) ? 'checked' : '' }}>
            <label>{{ $permiso->name }} - {{ $permiso->description }}</label>
        </div>
    @endforeach

    <button type="submit">Guardar</button>
</form>
@endsection
