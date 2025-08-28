<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Aplicación de Login</title>
    <link rel="stylesheet" href="{{url('assets/css/bootstrap.min.css')}}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>
<body>
    <main class="container">
        @include('layouts.partials.navbar')
        @include('layouts.partials.messages')
        @yield('content')
        
         @yield('scripts')
    </main>

    @include('layouts.partials.footer')
    <script src="{{url('assets/js/bootstrap.bundle.min.js')}}"></script>
</body>
</html>