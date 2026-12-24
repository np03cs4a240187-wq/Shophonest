<?php
// Reads offers and prices from the database, and turns the model's
// numbers into the credibility estimate that shoppers see.

// Returns every offer with its average rating and credibility estimate.
// Pass a product id to get the offers of that product only.
function get_offers($pdo, $productId = null)
{
    // LEFT JOIN keeps offers that have no reviews yet.
    // AVG ignores NULL, so reviews without a score don't change the average.
    $sql = 'SELECT offers.id, offers.product_id, offers.price, sellers.name AS seller,
                   AVG(reviews.rating) AS rating,
                   COUNT(reviews.id) AS review_count,
                   AVG(reviews.suspicious_score) AS suspicious,
                   COUNT(reviews.suspicious_score) AS scored_count
            FROM offers
            JOIN sellers ON sellers.id = offers.seller_id
            LEFT JOIN reviews ON reviews.offer_id = offers.id AND reviews.is_hidden = 0';

    if ($productId) {
        $sql .= ' WHERE offers.product_id = ?';
    }
    $sql .= ' GROUP BY offers.id, offers.product_id, offers.price, sellers.name ORDER BY offers.price';

    $statement = $pdo->prepare($sql);
    $statement->execute($productId ? [$productId] : []);

    $offers = [];
    foreach ($statement->fetchAll() as $offer) {
        $offer['price'] = (float) $offer['price'];
        $offer['rating'] = round((float) $offer['rating'], 1);
        $offer['credibility'] = get_credibility($offer['suspicious'], $offer['scored_count']);
        $offers[] = $offer;
    }
    return $offers;
}

// Turns the average suspicious score (0 to 1) into a credibility estimate out
// of 100. Returns null if no review has been scored, so we never invent a number.
function get_credibility($suspicious, $scoredCount)
{
    if ($scoredCount == 0) {
        return null;
    }
    $middle = round(100 * (1 - $suspicious));

    // Fewer reviews means we are less sure, so the range gets wider.
    // 5 reviews gives 9 points each side, 25 reviews gives 4.
    $margin = round(20 / sqrt($scoredCount));

    if ($middle >= 65) {
        $label = 'Few warning signs';
    } elseif ($middle >= 45) {
        $label = 'Some warning signs';
    } else {
        $label = 'Several warning signs';
    }

    return [
        'middle' => $middle,
        'low' => max(0, $middle - $margin),
        'high' => min(100, $middle + $margin),
        'label' => $label,
    ];
}

// Lowest price across all sellers for each recorded date, for the chart
function get_price_history($pdo, $productId)
{
    $statement = $pdo->prepare(
        'SELECT price_history.recorded_on, MIN(price_history.price) AS price
         FROM price_history
         JOIN offers ON offers.id = price_history.offer_id
         WHERE offers.product_id = ?
         GROUP BY price_history.recorded_on
         ORDER BY price_history.recorded_on'
    );
    $statement->execute([$productId]);
    return $statement->fetchAll();
}
