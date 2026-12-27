<footer class="site-footer">
    <div class="page-width">
        <div>
            <a class="logo" href="{{ route('home') }}">
                <img src="{{ asset('images/logo.svg') }}" alt="" width="26" height="32"> ShopHonest
            </a>
            <p>A final year project by Aditya Shiwakoti. Products, sellers, prices and reviews shown here are demo data.</p>
        </div>
        <nav aria-label="Footer">
            <a href="{{ route('about') }}">How estimates work</a>
            <a href="{{ route('about') }}#limits">Where they can be wrong</a>
            <a href="{{ route('saved') }}">Saved</a>
            <a href="{{ route('login') }}">Log in</a>
        </nav>
    </div>
</footer>
