<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <header>
        <img src="{{ asset('images/seaerch.webp') }}" alt="search images" width="50" height="50">
        @yield('header')
        @include('sidemenu')
    </header>
    <main>
        @yield('maincontent')
    </main>
    <footer>
         @yield(section: 'footer')
    </footer>
  
</body>
</html>