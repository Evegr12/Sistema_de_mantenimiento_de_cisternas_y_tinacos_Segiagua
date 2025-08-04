    @extends('layouts.app-master')
    @section('content')
        <h1 class="container">Home</h1>
        @auth
            <p>Bienvenido {{auth()->user()->name ?? auth()->user()->username}}!/p>
            <form method="POST" action="{{ route('logout') }}">
                              @csrf
                              <button type="submit" class="dropdown-item">Cerrar sesión</button>
                          </form>
        @endauth

        @guest
            <p>Para ver el contenido <a href="/login">inicia sesión</a></p>
        @endguest
    @endsection
