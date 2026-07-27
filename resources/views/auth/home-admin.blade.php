<style>
.badge-custom-success {
  background-color: #4caf5080; /* verde suave */
  color: #2e7d32;
  border-radius: 10px;
  padding: 0.01em 0.5em;
}
.badge-custom-warning {
  background-color: #ffca2880; /* amarillo suave */
  color: #f57f17;
  border-radius: 10px;
  padding: 0.01em 0.5em;
}
.badge-custom-danger {
  background-color: #e5737380; /* rojo pastel */
  color: #c62828;
  border-radius: 10px;
  padding: 0.01em 0.5em;
}
</style>

@extends('layouts.app-master')

@section('content')
<div class="container py-4">

    <h2 class="mb-4 text-center">¡Bienvenido!</h2>

    @auth
        <div class="mb-4 text-center">
            <p>
                <strong>Rol:</strong> {{ auth()->user()->role }} <br>
                <strong>{{ auth()->user()->name ?? auth()->user()->username }}</strong>
            </p>
        </div>

        <div class="d-flex justify-content-center gap-4 flex-wrap mb-5">
            <a href="{{ route('admin.usuarios') }}" class="btn btn-outline-primary">Usuarios registrados</a>
            <a href="{{ route('admin.permisos') }}" class="btn btn-outline-success">Permisos</a>
            <a href="{{route('reportes.create')}}" class="btn btn-outline-warning">Crear reporte</a>
            <a href="{{route('reportes.index')}}" class="btn btn-outline-danger">Ver reportes</a>
        </div>

        <h3 class="text-center mb-4">Tablero de servicios por alcaldía</h3>

        <div class="row">
            @foreach($procesosPorAlcaldia as $item)
                <div class="col-md-4">
                    <div class="card mb-3 shadow" onclick="window.location='{{ route('reportes.porAlcaldia', $item->id_alcaldia) }}'" style="cursor:pointer;">
                        <div class="card-body">
                            <center><h5 class="card-title">{{ $item->alcaldia }}</h5></center>
                            <p class="card-text">
                                <center><strong>Total de reportes:</strong> {{ $item->total }}</center>
                            </p>
                            <div class="d-flex flex-column gap-1">
                                <span class="badge-custom-success text-dark">Completados: {{ $item->completados }}</span>
                                <span style="background-color: #9eeaf9; padding: 0.1em 0.5em; border-radius: 0.8rem; font-weight: 400;" class="text-dark">Pendientes: {{ $item->pendientes }}</span>
                                <span class="badge-custom-warning text-dark">En proceso: {{ $item->en_proceso }}</span>
                                <span class="badge-custom-danger text-dark">Incompletos: {{ $item->incompletos }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    @endauth

    @guest
        <div class="text-center">
            <p>Para ver el contenido <a href="/login" class="btn btn-primpor hacerary">inicia sesión</a></p>
        </div>
    @endguest

</div>
@endsection
