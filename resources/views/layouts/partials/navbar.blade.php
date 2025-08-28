<nav class="navbar navbar-expand-lg bg-body-tertiary w-100">
  <div class="container-fluid px-2">

    <!-- Logo -->
    <div class="d-flex flex-column align-items-start">
      <a>
        <img src="{{ asset('assets/img/bannerSegiagua.png') }}" alt="bannerSEGIAGUA" class="img-fluid" style="max-height: 100px;">
      </a>
      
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
      <!-- Botón Home debajo del logo -->
<a class="btn d-flex align-items-center border rounded"
   href="{{ $homeRoute }}"
   style="border: 15px solid #8ad1bf; color: #131212; background-color: transparent;"
   onmouseover="this.style.backgroundColor='#8ad1bf'"
   onmouseout="this.style.backgroundColor='transparent'">
    <img src="{{ asset('assets/img/home.png') }}"
         alt="home"
         style="width:34px; height:34px; margin-right:6px;">
    <span style="font-weight: 500;">Home</span>
</a>


    </div>

    <!-- Botón hamburguesa para móviles -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
      aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Contenido colapsable -->
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <!-- Menú de usuario -->
      <ul class="navbar-nav mb-2 mb-lg-0 ms-auto">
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
