<?php
// Search results with filters
require_once 'includes/functions.php';
require_once 'includes/data.php';
require_once 'includes/ml_client.php';
require_once 'includes/ranking.php';

score_new_reviews($pdo);

// The form uses GET, so the filters are in the address bar and a search can be
// bookmarked or saved. (float) and (int) turn anything unexpected into a number.
$q = get_text('q');
$category = get_text('category');
$budget = (float) ($_GET['budget'] ?? 0);
$minRating = (float) ($_GET['min_rating'] ?? 0);
$minCredibility = (int) ($_GET['min_credibility'] ?? 0);

$categories = $pdo->query('SELECT DISTINCT category FROM products ORDER BY category')->fetchAll(PDO::FETCH_COLUMN);

// Step 1: find products by text and category. The ? marks are filled in by
// execute(), so what the user types can never become part of the SQL (SQL injection).
$statement = $pdo->prepare(
    "SELECT * FROM products
     WHERE CONCAT_WS(' ', name, brand, model, variant, category, description) LIKE ?
       AND (? = '' OR category = ?)
     ORDER BY name, variant"
);
$statement->execute(["%$q%", $category, $category]);
$products = $statement->fetchAll();

// Step 2: for each product, keep only the offers that pass the other filters
$results = [];
foreach ($products as $product) {
    $offers = [];
    foreach (get_offers($pdo, $product['id']) as $offer) {
        $credibility = $offer['credibility']['middle'] ?? 0;
        if ($budget > 0 && $offer['price'] > $budget) continue;
        if ($offer['rating'] < $minRating) continue;
        if ($credibility < $minCredibility) continue;
        $offers[] = $offer;
    }
    if ($offers) {
        $product['offers'] = rank_offers($offers, 'balanced');
        $product['lowest'] = min(array_column($offers, 'price'));
        $results[] = $product;
    }
}

$pageTitle = 'Search';
require 'includes/header.php';
?>

<div class="page-width page">
    <h1><?= $q !== '' ? 'Results for “' . e($q) . '”' : ($category !== '' ? e($category) : 'Browse everything') ?></h1>

    <div class="row g-5">
        <form class="col-lg-3 filters">
            <label>Product or model
                <input type="search" name="q" value="<?= e($q) ?>">
            </label>
            <label>Category
                <select name="category">
                    <option value="">All</option>
                    <?php foreach ($categories as $name): ?>
                        <option <?= $name === $category ? 'selected' : '' ?>><?= e($name) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Budget in NPR
                <input type="number" name="budget" min="0" value="<?= $budget ?: '' ?>" placeholder="5000">
            </label>
            <label>Lowest star rating
                <select name="min_rating">
                    <?php foreach (['0' => 'Any', '3' => '3 and up', '4' => '4 and up', '4.5' => '4.5 and up'] as $value => $text): ?>
                        <option value="<?= $value ?>" <?= (float) $value === $minRating ? 'selected' : '' ?>><?= $text ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Lowest review credibility
                <select name="min_credibility">
                    <?php foreach ([0 => 'Any', 45 => '45 and up', 65 => '65 and up'] as $value => $text): ?>
                        <option value="<?= $value ?>" <?= $value === $minCredibility ? 'selected' : '' ?>><?= $text ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <button class="button">Apply filters</button>
            <a href="search.php">Clear</a>
        </form>

        <div class="col-lg-9">
            <?php if (!$results): ?>
                <p class="large">Nothing matches those filters. Try a higher budget or fewer filters.</p>
                <?php if ($minCredibility > 0): ?>
                    <p>Sellers without a review estimate are left out while the credibility filter is on.</p>
                <?php endif; ?>
            <?php endif; ?>

            <?php foreach ($results as $product): $best = $product['offers'][0]; ?>
                <a class="result" href="product.php?id=<?= $product['id'] ?>">
                    <img class="photo" src="assets/img/<?= e($product['image']) ?>" alt=""
                         style="view-transition-name: product-<?= $product['id'] ?>">
                    <span>
                        <strong class="title"><?= e($product['name']) ?></strong>
                        <?= e($product['variant']) ?><br>
                        <small><?= e($product['description']) ?></small>
                    </span>
                    <span>
                        <small>From NPR</small>
                        <strong class="price"><?= number_format($product['lowest']) ?></strong>
                        <small><?= count($product['offers']) ?> matching <?= count($product['offers']) === 1 ? 'seller' : 'sellers' ?></small>
                    </span>
                    <span>
                        <small>First in balanced ranking</small><br>
                        <strong><?= e($best['seller']) ?>, <?= npr($best['price']) ?></strong><br>
                        <small><?= $best['credibility'] ? e($best['credibility']['label']) . ' in reviews' : 'Review estimate unavailable' ?></small>
                    </span>
                </a>
            <?php endforeach; ?>

            <?php if ($results): ?>
                <form class="save-search" method="post" action="save.php">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="save_search">
                    <?php foreach (['q' => $q, 'category' => $category, 'budget' => $budget, 'min_rating' => $minRating, 'min_credibility' => $minCredibility] as $name => $value): ?>
                        <input type="hidden" name="<?= $name ?>" value="<?= e($value) ?>">
                    <?php endforeach; ?>
                    <button class="button button-white">Save this search</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require 'includes/footer.php'; ?>
