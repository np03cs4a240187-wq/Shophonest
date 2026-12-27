<header class="site-header navbar navbar-expand-md">
    <div class="page-width">
        <a class="logo" href="{{ route('home') }}">
            <img src="{{ asset('images/logo.svg') }}" alt="" width="26" height="32"> ShopHonest
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                aria-controls="menu" aria-expanded="false" aria-label="Open menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <nav class="collapse navbar-collapse" id="menu" aria-label="Main">
            <a href="{{ route('search') }}">Browse</a>
            <a href="{{ route('saved') }}">Saved</a>
            <a href="{{ route('about') }}">How it works</a>
            <a href="{{ route('login') }}">Log in</a>
        </nav>
    </div>
</header>
