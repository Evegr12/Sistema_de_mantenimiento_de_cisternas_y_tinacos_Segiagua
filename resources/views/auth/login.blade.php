@extends('layouts.auth-master')

@section('content')
<div class="d-flex justify-content-center align-items-center vh-100">
    <div class="text-center" style="width: 100%; max-width: 400px;">
        <img src="{{ asset('assets/img/logoSegiagua.png') }}" alt="logoSEGIAGUA" class="img-fluid mb-4" style="max-height: 150px;">

        <form action="/login" method="POST">
            @csrf
            <h2>Inicia sesión</h2>
            @include('layouts.partials.messages')

            <div class="mb-3 text-start">
                <label for="exampleInputEmail1" class="form-label text-start">Usuario / Correo</label>
                <input type="text" name="username" class="form-control" id="exampleInputEmail1">
            </div>

            <div class="mb-3 text-start">
                <label for="exampleInputPassword1" class="form-label">Contraseña</label>
                <input type="password" name="password" class="form-control" id="exampleInputPassword1">
            </div>

            <div class="mb-3 text-start">
                <a href="/register">Crear una cuenta</a>
            </div>

            <button type="submit" class="btn btn-primary w-100">Iniciar sesión</button>
        </form>
    </div>
</div>
@endsection
