<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">

    <!-- Logo -->
    <a class="navbar-brand">
      <img src="{{ asset('assets/img/bannerSegiagua.png') }}" alt="bannerSEGIAGUA" class="img-fluid" style="max-height: 100px;">
    </a>

    <!-- Botón hamburguesa para móviles -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
      aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Contenido colapsable -->
    @php
      if(auth()->user()->role === 'administrador') {
          $homeRoute = route('admin.home');
      } elseif(auth()->user()->role === 'capturista') {
          $homeRoute = route('capturista.home');
      } elseif(auth()->user()->role === 'extractor') {
          $homeRoute = route('extractor.home');
      } elseif(auth()->user()->role === 'limpiador') {
          $homeRoute = route('limpiador.home');
      } elseif(auth()->user()->role === 'llenador') {
          $homeRoute = route('llenador.home');
      } else {
          $homeRoute = route('home'); // ruta por defecto
      }
    @endphp

    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0 mt-3 mt-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="{{ $homeRoute }}" style="text-align: right">Home</a>
        </li>
      </ul>
    </div>

      <!-- Menú de usuario -->
      <ul class="navbar-nav mb-2 mb-lg-0">
        @auth
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown"
            aria-expanded="false">
            {{ auth()->user()->name ?? auth()->user()->username }}
          </a>
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
            <li><a class="dropdown-item" href="{{ route('perfil') }}">Perfil</a></li>
            <li><a class="dropdown-item" href="{{ route('configuracion') }}">Configuración</a></li>
            <li><hr class="dropdown-divider"></li>
            <li>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="dropdown-item">Cerrar sesión</button>
                </form>
            </li>
        </ul>
        </li>
        @endauth
      </ul>
    </div>
  </div>
</nav>
