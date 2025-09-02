@extends('layouts.app-master')

@section('content')
<div class="mt-3">
    <a href="{{ auth()->user()->homeRoute() }}">
    <img src="{{ asset('assets/img/volver-atras.png') }}" width="35" height="35" alt="Volver">
</a>
<div class="container py-4">
    <h2 class="text-center mb-4">Configuración de Cuenta</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card mx-auto" style="max-width: 500px;">
        <div class="card-body">
            <form action="{{ route('perfil.update') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nueva contraseña</label>
                    <input type="password" name="password" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Confirmar contraseña</label>
                    <input type="password" name="password_confirmation" class="form-control">
                </div>
                <button type="submit" class="btn btn-primary w-100">Actualizar contraseña</button>
            </form>
        </div>
    </div>
</div>
@endsection
