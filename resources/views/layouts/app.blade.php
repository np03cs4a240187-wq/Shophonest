<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Compare prices and reviews') | ShopHonest</title>
    <link rel="icon" href="{{ asset('assets/img/logo.svg') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
</head>
<body class="@yield('bodyClass')">
<header class="site-header navbar navbar-expand-md">
    <div class="page-width">
        <a class="logo" href="{{ route('home') }}"><img src="{{ asset('assets/img/logo.svg') }}" alt="" width="26" height="32"> ShopHonest</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"><span class="navbar-toggler-icon"></span></button>
        <nav class="collapse navbar-collapse" id="menu">
            <a href="{{ route('search') }}">Browse</a>
            <a href="{{ route('saved') }}">Saved</a>
            <a href="{{ route('about') }}">How it works</a>
            @if(session('laravel_user'))
                <form method="POST" action="{{ route('logout') }}" class="d-inline">@csrf<button class="nav-button">Log out</button></form>
            @else
                <a href="{{ route('login') }}">Log in</a>
            @endif
        </nav>
    </div>
</header>
<main>
@if(session('message'))<div class="page-width"><p class="message">{{ session('message') }}</p></div>@endif
@if($errors->any())<div class="page-width"><p class="message">{{ $errors->first() }}</p></div>@endif
@yield('content')
</main>
<footer class="site-footer">
    <div class="page-width">
        <div><a class="logo" href="{{ route('home') }}"><img src="{{ asset('assets/img/logo.svg') }}" alt="" width="26" height="32"> ShopHonest</a>
            <p>A final year project. Products, sellers, prices and reviews shown here are demo data.</p></div>
        <nav><a href="{{ route('about') }}">How estimates work</a><a href="{{ route('saved') }}">Saved</a></nav>
    </div>
</footer>
<script src="{{ asset('assets/vendor/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/script.js') }}"></script>
</body>
</html>
