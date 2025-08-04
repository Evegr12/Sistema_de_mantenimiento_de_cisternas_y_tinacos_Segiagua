@extends('layouts.app-master')
@section('content')
    <h2>¡Bienvenido!</h2>
     @auth
    <p>
        Role: <b>{{ auth()->user()->role }}</b><br>
        <b>{{auth()->user()->name ?? auth()->user()->username}}</b><br>
    </p>
        @endauth

        @guest
            <p>Para ver el contenido <a href="/login">inicia sesión</a></p>
        @endguest
@endsection
