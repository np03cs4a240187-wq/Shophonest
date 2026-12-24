<?php
// Home page
require_once 'includes/functions.php';
require_once 'includes/data.php';
require_once 'includes/ml_client.php';

score_new_reviews($pdo);

// Product 1, the Sangeet H20, is the example shown on this page
$product = $pdo->query('SELECT * FROM products WHERE id = 1')->fetch();
$offers = get_offers($pdo, 1);
$history = get_price_history($pdo, 1);
$cheapest = $offers[0];

$categories = [
    'Bags' => 'bag.jpg',
    'Shoes' => 'shoes.jpg',
    'Kitchen' => 'kettle.jpg',
    'Phones' => 'phone.jpg',
];

$bodyClass = 'home';
require 'includes/header.php';
?>

<section class="hero">
    <div class="stage">
        <div class="hero-text">
            <h1>Same<br> headphones.<br> Four sellers.<br> Four prices.</h1>
            <form class="search-box" action="search.php">
                <input type="search" name="q" placeholder="Product or model number" aria-label="Product or model number">
                <button class="button">Compare prices</button>
            </form>
            <p class="try">Try
                <a href="search.php?q=Sangeet+H20">Sangeet H20</a>
                <a href="search.php?q=kettle">a steel kettle</a>
                <a href="search.php?q=running+shoes">running shoes</a>
            </p>
        </div>

        <div class="hero-art">
            <a href="product.php?id=1">
                <img class="photo hero-photo" src="assets/img/headphones.jpg" alt="Sangeet H20 headphones, black">
            </a>
            <!-- The string is an SVG path. script.js draws it while the page scrolls. -->
            <svg class="only-desktop" viewBox="0 0 860 820" aria-hidden="true">
                <path class="string" d="M2400,-400 C1700,-300 1000,-47 860,0 C800,20 740,70 668,102 C560,150 370,190 370,300 C370,410 540,430 688,432 C800,434 800,560 690,600 C620,625 540,640 462,632 C360,622 260,550 168,532 C66,512 50,600 60,660 C72,732 0,750 0,820"/>
            </svg>
            <svg class="only-mobile" viewBox="0 0 390 590" aria-hidden="true">
                <path class="string" d="M1100,-50 C500,-40 400,10 305,32 C160,60 90,90 100,140 C110,190 60,190 85,208 C160,235 230,245 305,252 C370,262 385,330 340,372 C290,412 230,400 189,408 C90,425 8,480 8,600"/>
            </svg>

            <?php foreach ($offers as $offer): ?>
                <a class="tag hero-tag" href="product.php?id=1#sellers">
                    <span class="tag-body">
                        <strong><?= e($offer['seller']) ?></strong>
                        <small>NPR</small>
                        <span class="tag-price"><?= number_format($offer['price']) ?></span>
                        <small><?= $offer['credibility'] ? e($offer['credibility']['label']) . ' in reviews' : 'Review estimate unavailable' ?></small>
                    </span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="how">
    <div class="stage">
        <svg class="only-desktop" viewBox="0 0 1440 700" preserveAspectRatio="none" aria-hidden="true">
            <path class="string" d="M640,0 C640,120 730,180 730,290 C730,380 620,390 620,310 C620,240 720,240 720,340 C720,560 420,560 260,570 C120,578 36,610 36,700"/>
        </svg>
        <div class="row">
            <div class="col-xl-5">
                <h2><?= e($cheapest['seller']) ?> is cheapest. Look closer.</h2>
                <p class="large">A low price is only part of the story. We put an estimate of its reviews next to the price
                    and leave the choice to you.</p>
                <?php $credibility = $cheapest['credibility']; require 'includes/credibility_scale.php'; ?>
            </div>
            <div class="col-xl-5 offset-xl-2 steps">
                <div>
                    <h3>We match the exact model</h3>
                    <p>Black with black, 128 GB with 128 GB. Different versions are never compared as if they were the same.</p>
                </div>
                <div>
                    <h3>We read the reviews</h3>
                    <p>English reviews get an estimated range. Romanized Nepali reviews are shown, but not scored yet.</p>
                </div>
                <div>
                    <h3>We show our working</h3>
                    <p>Every order comes with the price, rating and credibility points that put it there.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require 'includes/price_chart.php'; ?>

<section class="categories">
    <div class="stage">
        <svg class="only-desktop" viewBox="0 0 1440 860" preserveAspectRatio="none" aria-hidden="true">
            <path class="string" d="M1235,0 C1235,260 1230,380 1120,500 C1010,620 1120,760 980,760 C860,760 720,760 720,860"/>
        </svg>
        <h2>What are you comparing today?</h2>
        <?php foreach ($categories as $name => $image): ?>
            <a class="category category-<?= strtolower($name) ?>" href="search.php?category=<?= $name ?>">
                <img class="photo" src="assets/img/<?= $image ?>" alt="">
                <?= $name ?>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section class="before-you-pay">
    <div class="page-width">
        <div>
            <h2>Know before you pay.</h2>
            <p class="large">Our review scores are estimates. They can be wrong, and we say so when we aren't sure.</p>
            <a class="button button-white" href="about.php">See how estimates work</a>
        </div>
        <div class="big-tag">
            <h3>What we can't tell you</h3>
            <p>Who really wrote a review</p>
            <p>Whether a seller will deliver on time</p>
            <p>What the price will be next week</p>
        </div>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
