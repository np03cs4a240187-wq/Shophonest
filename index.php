
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopHonest | Shop Smarter</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            Shop<span>Honest</span>
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#products">Products</a></li>
                <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Login</a></li>
            </ul>
        </div>
    </div>
</nav>

<section class="hero">
    <div class="container text-center">
        <h1>Shop Smarter. Buy with Confidence.</h1>
        <p>Compare prices, understand review credibility and make better shopping decisions.</p>

        <form class="search-box" action="#" method="GET">
            <input type="text" name="search"
                   placeholder="Search for a product...">
            <button type="submit">Search</button>
        </form>
    </div>
</section>

<section class="container my-5" id="features">
    <h2 class="text-center mb-4">Why ShopHonest?</h2>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="feature-card">
                <h4>Price Comparison</h4>
                <p>Compare product prices from different sellers in one place.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="feature-card">
                <h4>Review Analysis</h4>
                <p>Use machine learning to identify potentially suspicious reviews.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="feature-card">
                <h4>Smart Recommendations</h4>
                <p>Discover products using price, ratings and review credibility.</p>
            </div>
        </div>
    </div>
</section>

<section class="container my-5" id="products">
    <h2 class="text-center mb-4">Featured Products</h2>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="product-card">
                <div class="product-placeholder">Smartphone</div>
                <h5>Smartphone</h5>
                <p>Compare prices from different sellers.</p>
                <button class="btn btn-primary">View Comparison</button>
            </div>
        </div>

        <div class="col-md-4">
            <div class="product-card">
                <div class="product-placeholder">Laptop</div>
                <h5>Laptop</h5>
                <p>Find the best available seller offer.</p>
                <button class="btn btn-primary">View Comparison</button>
            </div>
        </div>

        <div class="col-md-4">
            <div class="product-card">
                <div class="product-placeholder">Headphones</div>
                <h5>Headphones</h5>
                <p>Check prices and review credibility.</p>
                <button class="btn btn-primary">View Comparison</button>
            </div>
        </div>
    </div>
</section>

<footer>
    <p>© 2026 ShopHonest. Shop smarter. Buy with confidence.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>
