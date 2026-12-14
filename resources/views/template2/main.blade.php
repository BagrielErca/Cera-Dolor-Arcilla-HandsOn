<!DOCTYPE html>
<html lang="en">
<head>
     @vite(['resources/sass/app.scss','resources/js/app.js',])
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>@yield('title')</title>
    @stack('styles')
</head>
<body style="background-color:white; font-family: 'Poppins', sans-serif; color: black;">
    @include('template2.header')
    <div class="my-3">
        @yield('content')
        

    @include('template2.footer')
    </div>
</body>
</html>
