<?php
// Dark price history section, used on the home page and the product page.
// The page sets $product, $offers and $history before including this file.
$prices = array_map('floatval', array_column($history, 'price'));
$dates = array_column($history, 'recorded_on');
$lowestEver = min($prices);
$lowestMonth = date('F', strtotime($dates[array_search($lowestEver, $prices)]));
$cheapest = $offers[0];   // get_offers() sorts by price
$saving = $cheapest['price'] - $lowestEver;

$chartData = [
    'months' => array_map(fn($date) => date('M', strtotime($date)), $dates),
    'prices' => $prices,
];
?>
<section class="price-history">
    <svg class="lead-in" aria-hidden="true"><path class="string"/></svg>
    <div class="page-width">
        <?php if ($saving > 0): ?>
            <h2>These were <?= npr($saving) ?> cheaper in <?= $lowestMonth ?>.</h2>
        <?php else: ?>
            <h2>This is the lowest price we have recorded.</h2>
        <?php endif; ?>
        <p>Lowest price for the <?= e($product['name']) ?> across <?= count($offers) ?> sellers. Demo data.</p>

        <div class="chart-box">
            <canvas id="price-chart" role="img" data-chart="<?= e(json_encode($chartData)) ?>"
                    aria-label="Line chart of the lowest price each month. Lowest: <?= npr($lowestEver) ?> in <?= $lowestMonth ?>. Today: <?= npr($cheapest['price']) ?>."></canvas>
            <div class="tag chart-tag">
                <div class="tag-body">
                    <strong>Lowest today</strong>
                    <small>NPR</small>
                    <span class="tag-price"><?= number_format($cheapest['price']) ?></span>
                    <small><?= e($cheapest['seller']) ?></small>
                </div>
            </div>
        </div>
    </div>
</section>
<script src="assets/vendor/chart.umd.js"></script>
