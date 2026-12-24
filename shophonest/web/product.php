<?php
// Product page: compares every seller of one exact product
require_once 'includes/functions.php';
require_once 'includes/data.php';
require_once 'includes/ml_client.php';
require_once 'includes/ranking.php';

$id = (int) ($_GET['id'] ?? 0);
$statement = $pdo->prepare('SELECT * FROM products WHERE id = ?');
$statement->execute([$id]);
$product = $statement->fetch();

if (!$product) {
    http_response_code(404);
    $pageTitle = 'Not found';
    require 'includes/header.php';
    echo '<div class="page-width page"><h1>We don\'t have that product</h1><a href="search.php">Browse everything</a></div>';
    require 'includes/footer.php';
    exit;
}

$modelIsOnline = score_new_reviews($pdo);

$priority = get_text('priority');
if (!isset(WEIGHTS[$priority])) {
    $priority = 'balanced';
}

$offers = get_offers($pdo, $id);
$ranked = rank_offers($offers, $priority);
$first = $ranked[0];
$weights = get_weights($priority, has_all_estimates($offers));
$history = get_price_history($pdo, $id);
$sellerCount = count($offers);

$statement = $pdo->prepare('SELECT label, value FROM product_specs WHERE product_id = ?');
$statement->execute([$id]);
$specs = $statement->fetchAll();

// Other versions of the same model, for example 128 GB and 256 GB
$statement = $pdo->prepare('SELECT id, variant FROM products WHERE brand = ? AND model = ? ORDER BY variant');
$statement->execute([$product['brand'], $product['model']]);
$variants = $statement->fetchAll();

$statement = $pdo->prepare(
    'SELECT reviews.*, sellers.name AS seller
     FROM reviews
     JOIN offers ON offers.id = reviews.offer_id
     JOIN sellers ON sellers.id = offers.seller_id
     WHERE offers.product_id = ? AND reviews.is_hidden = 0
     ORDER BY reviews.id'
);
$statement->execute([$id]);
$reviews = $statement->fetchAll();

// Show the reviews of one seller only, if the visitor picked one
$sellerFilter = get_text('seller');
$shownReviews = array_filter($reviews, fn($review) => $sellerFilter === '' || $review['seller'] === $sellerFilter);

// The page would be very long with every review, so start with five
$shownCount = count($shownReviews);
if (!isset($_GET['all'])) {
    $shownReviews = array_slice($shownReviews, 0, 5);
}

// Decides the label, icon and explanation for one review
function review_estimate($review)
{
    if ($review['language'] === 'nepali') {
        return ['Not scored', 'none', 'Written in Romanized Nepali. Our model has only learned English, so we don\'t guess.'];
    }
    if ($review['suspicious_score'] === null) {
        return ['Not scored yet', 'none', 'We\'ll estimate it the next time the review service is running.'];
    }
    if ($review['suspicious_score'] >= SUSPICIOUS_LIMIT) {
        return ['Potentially suspicious', 'warning', 'The wording is close to the computer-written reviews our model learned from.'];
    }
    return ['No strong warning signs', 'fine', 'The wording is closer to the human-written reviews our model learned from.'];
}

$pageTitle = $product['name'];
$bodyClass = 'product';
require 'includes/header.php';
?>

<section class="product-top">
    <div class="stage">
        <svg class="only-desktop" viewBox="0 0 1440 780" preserveAspectRatio="none" aria-hidden="true">
            <path class="string" d="M-1500,240 L-20,240 C130,220 260,300 420,330 C560,356 600,470 520,560 C430,660 36,610 36,780"/>
        </svg>
        <div class="product-photo">
            <img class="photo" src="assets/img/<?= e($product['image']) ?>" alt="<?= e($product['name'] . ', ' . $product['variant']) ?>"
                 style="view-transition-name: product-<?= $id ?>">
        </div>
        <div class="product-details">
            <a href="search.php?category=<?= e($product['category']) ?>"><strong><?= e($product['category']) ?></strong></a>
            <h1><?= e($product['name']) ?></h1>
            <p class="large soft"><?= e($product['description']) ?>, <?= e(lcfirst($product['variant'])) ?></p>

            <p class="price-range">
                NPR <?= number_format($offers[0]['price']) ?><?= $sellerCount > 1 ? ' to ' . number_format(end($offers)['price']) : '' ?>
            </p>
            <p class="soft"><?= number_word($sellerCount) ?> sellers have this exact version.</p>

            <div class="variants">
                <?php foreach ($variants as $variant): ?>
                    <a href="product.php?id=<?= $variant['id'] ?>" <?= $variant['id'] == $id ? 'aria-current="true"' : '' ?>><?= e($variant['variant']) ?></a>
                <?php endforeach; ?>
            </div>

            <dl>
                <div><dt>Model</dt><dd><?= e($product['model']) ?></dd></div>
                <?php foreach ($specs as $spec): ?>
                    <div><dt><?= e($spec['label']) ?></dt><dd><?= e($spec['value']) ?></dd></div>
                <?php endforeach; ?>
            </dl>

            <form class="actions" method="post" action="save.php">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="save_product">
                <input type="hidden" name="product_id" value="<?= $id ?>">
                <a class="button" href="#sellers">Compare <?= strtolower(number_word($sellerCount)) ?> sellers</a>
                <button class="button button-white">Save this product</button>
            </form>
        </div>
    </div>
</section>

<section class="sellers" id="sellers">
    <div class="page-width">
        <div class="sellers-heading">
            <div>
                <h2><?= number_word($sellerCount) ?> sellers, ranked your way</h2>
                <p class="soft">
                    Price counts for <?= $weights['price'] ?>%, star rating <?= $weights['rating'] ?>%<?= $weights['credibility'] ? ', review credibility ' . $weights['credibility'] . '%' : '' ?>.
                </p>
            </div>
            <!-- Each choice is a normal link. The page reloads with a new order, and the
                 view-transition-name on each row lets the browser slide it into place. -->
            <nav class="ranking-control" aria-label="Rank sellers by">
                <?php foreach (PRIORITY_NAMES as $key => $name): ?>
                    <a href="product.php?id=<?= $id ?>&priority=<?= $key ?>#sellers" <?= $key === $priority ? 'aria-current="true"' : '' ?>><?= $name ?></a>
                <?php endforeach; ?>
            </nav>
        </div>

        <?php if (!has_all_estimates($offers)): ?>
            <p class="message">
                <?= $modelIsOnline ? 'Some sellers have no review estimate yet.' : 'Review estimates are unavailable right now.' ?>
                Prices and star ratings still work, and the ranking uses only those.
            </p>
        <?php endif; ?>

        <div class="sellers-grid">
            <div class="seller-list">
                <?php foreach ($ranked as $offer): ?>
                    <article class="seller" style="view-transition-name: offer-<?= $offer['id'] ?>">
                        <div><span class="price"><?= round($offer['score']) ?></span><small>of 100</small></div>
                        <h3><?= e($offer['seller']) ?></h3>
                        <div><small>NPR</small><span class="price"><?= number_format($offer['price']) ?></span></div>
                        <div>
                            <strong class="title"><?= $offer['review_count'] ? number_format($offer['rating'], 1) . ' ★' : 'No rating' ?></strong>
                            <small><?= $offer['review_count'] ?> reviews</small>
                        </div>
                        <?php $credibility = $offer['credibility']; require 'includes/credibility_scale.php'; ?>
                    </article>
                <?php endforeach; ?>
            </div>

            <aside class="why-first">
                <h3>Why <?= e($first['seller']) ?> is first</h3>
                <p><?= e(explain_first($ranked)) ?></p>
                <?php foreach (['price' => 'Price', 'rating' => 'Star rating', 'credibility' => 'Review credibility'] as $key => $name): ?>
                    <?php if ($weights[$key] > 0): ?>
                        <div class="points">
                            <strong><?= $name ?></strong>
                            <span><?= number_format($first['points'][$key], 1) ?> of <?= $weights[$key] ?></span>
                            <div class="points-bar"><span style="width: <?= 100 * $first['points'][$key] / $weights[$key] ?>%"></span></div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
                <p class="total"><strong>Adds up to</strong><span><?= round($first['score']) ?> of 100</span></p>
            </aside>
        </div>
    </div>
</section>

<?php require 'includes/price_chart.php'; ?>

<section class="reviews" id="reviews">
    <div class="page-width row">
        <div class="col-lg-4">
            <h2>What people wrote</h2>
            <p class="soft"><?= count($reviews) ?> reviews. Our labels describe patterns in the writing. They never prove who wrote it.</p>
            <nav class="review-filter" aria-label="Show reviews from">
                <a href="product.php?id=<?= $id ?>&priority=<?= $priority ?>#reviews" <?= $sellerFilter === '' ? 'aria-current="true"' : '' ?>>
                    All sellers <span><?= count($reviews) ?></span>
                </a>
                <?php foreach ($offers as $offer): ?>
                    <a href="product.php?id=<?= $id ?>&priority=<?= $priority ?>&seller=<?= urlencode($offer['seller']) ?>#reviews" <?= $sellerFilter === $offer['seller'] ? 'aria-current="true"' : '' ?>>
                        <?= e($offer['seller']) ?> <span><?= $offer['review_count'] ?></span>
                    </a>
                <?php endforeach; ?>
            </nav>
        </div>

        <div class="col-lg-8">
            <?php foreach ($shownReviews as $review): [$label, $icon, $reason] = review_estimate($review); ?>
                <article class="review">
                    <p><strong><?= e($review['reviewer_name']) ?> &nbsp;<?= $review['rating'] ?> ★</strong>
                        <small class="soft">bought from <?= e($review['seller']) ?></small></p>
                    <p class="large"><?= e($review['review_text']) ?></p>
                    <p class="estimate estimate-<?= $icon ?>"><strong><?= $label ?></strong></p>
                    <p class="soft"><?= e($reason) ?></p>
                    <details>
                        <summary>Flag this review</summary>
                        <form method="post" action="flag.php">
                            <?= csrf_field() ?>
                            <input type="hidden" name="review_id" value="<?= $review['id'] ?>">
                            <label>Reason
                                <select name="reason">
                                    <option>Reads like an advert</option>
                                    <option>Not about this product</option>
                                    <option>Offensive or spam</option>
                                </select>
                            </label>
                            <button class="button">Send to admin</button>
                        </form>
                    </details>
                </article>
            <?php endforeach; ?>
            <?php if (count($shownReviews) < $shownCount): ?>
                <a class="button button-white" href="product.php?id=<?= $id ?>&priority=<?= $priority ?>&seller=<?= urlencode($sellerFilter) ?>&all=1#reviews">Show all <?= $shownCount ?> reviews</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
