<!-- Dentro del dropdown de usuario -->
<x-slot name="content">
    <!-- Aquí estaba el enlace a profile.edit, lo quitamos -->

    <!-- Authentication -->
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <x-dropdown-link
                onclick="event.preventDefault(); this.closest('form').submit();">
            Cerrar sesión
        </x-dropdown-link>
    </form>
</x-slot>

<!-- En la navegación responsive (para móvil) -->
<div class="mt-3 space-y-1">
    {{-- Eliminado el enlace a profile.edit --}}

    <!-- Authentication -->
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <x-responsive-nav-link 
                onclick="event.preventDefault(); this.closest('form').submit();">
            Cerrar sesión
        </x-responsive-nav-link>
    </form>
</div>

