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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-pap/8eZQK1+Pjs+yhQxPOsG/iU9/jbT3cP/Tk1r0h1Ec9OdF5g7G0Zl+W+4b7H8p3tB/qW5Iv6ke3O/5o2f7eg==" crossorigin="anonymous" referrerpolicy="no-referrer" />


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