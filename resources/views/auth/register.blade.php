@extends('layouts.auth-master')
@section('content')
<div class="d-flex justify-content-center align-items-center vh-100">
    <div class="text-center" style="width: 100%; max-width: 400px;">
        <form action="{{ route('register') }}" method="POST">
            @csrf
            <img src="{{ asset('assets/img/logoSegiagua.png') }}" alt="logoSEGIAGUA">
            <h3 style="margin:auto">Sistema de gestión de mantenimiento de tinacos y sisternas</h3> <br>
            <h4>Crea una cuenta</h4>
            @include('layouts.partials.messages')

            <div class="form-floating mb-3 text-start">
                <input type="text" placeholder="name" class="form-control" id="inputName" name="name" required>
                <label for="inputName" class="form-label">Nombre completo</label>
            </div>

            <div class="form-floating mb-3 text-start">
                <input type="email" placeholder="email" class="form-control" id="inputEmail" name="email" required>
                <label for="inputEmail" class="form-label">Correo</label>
            </div>

            <div class="form-floating mb-3  text-start">
                <input type="text" placeholder="username" class="form-control" id="inputUsername" name="username" required>
                <label for="inputUsername" class="form-label">Usuario</label>
            </div>

            <div class="form-floating mb-3 text-start">
                <select class="form-select" name="role" required aria-label="Tipo de rol">
                    <option selected disabled></option>
                    <option value="administrador">Administrador</option>
                    <option value="capturista">Capturista</option>
                    <option value="extractor">Extractor</option>
                    <option value="limpiador"> Limpiador</option>
                    <option value="llenador">Llenador</option>
                </select>
                <label for="role">Tipo de rol</label>
            </div>

            <div class="form-floating mb-3 text-start">
                <input type="password" name="password" placeholder="password" class="form-control" id="inputPassword" required>
                <label for="inputPassword" class="form-label">Contraseña</label>
            </div>

            <div class="form-floating mb-3 text-start">
                <input type="password" name="password_confirmation" placeholder="password_confirmation" class="form-control" id="inputPasswordConfirmation" required>
                <label for="inputPasswordConfirmation" class="form-label">Confirmar contraseña</label>
            </div>

            <div class="mb-3 text-start">
                <a href="{{ route('login') }}">Iniciar sesión</a>
            </div>

            <button type="submit" class="btn btn-primary w-100">Registrarse</button>
        </form>
    </div>
</div>

@endsection
