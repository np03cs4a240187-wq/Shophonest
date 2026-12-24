<?php
// Ranks the sellers of one product.
//
//   final score = price points + rating points + credibility points
//
// The weights say how many points each part can give. They always add up
// to 100. They are our own design choice, not a proven best formula.
const WEIGHTS = [
    'price'       => ['price' => 60, 'rating' => 20, 'credibility' => 20],
    'credibility' => ['price' => 20, 'rating' => 20, 'credibility' => 60],
    'balanced'    => ['price' => 40, 'rating' => 30, 'credibility' => 30],
];

const PRIORITY_NAMES = [
    'price'       => 'Lowest price',
    'credibility' => 'Most credible reviews',
    'balanced'    => 'Balanced',
];

// If even one seller has no estimate, credibility is not used for anyone.
// Otherwise that seller would lose points just because data is missing.
function has_all_estimates($offers)
{
    foreach ($offers as $offer) {
        if ($offer['credibility'] === null) {
            return false;
        }
    }
    return true;
}

function get_weights($priority, $useCredibility)
{
    $weights = WEIGHTS[$priority];
    if (!$useCredibility) {
        // Share the 100 points between price and rating only
        $total = $weights['price'] + $weights['rating'];
        $weights['price'] = round(100 * $weights['price'] / $total);
        $weights['rating'] = 100 - $weights['price'];
        $weights['credibility'] = 0;
    }
    return $weights;
}

function rank_offers($offers, $priority)
{
    if (!$offers) {
        return [];
    }

    $useCredibility = has_all_estimates($offers);
    $weights = get_weights($priority, $useCredibility);
    $lowest = min(array_column($offers, 'price'));
    $highest = max(array_column($offers, 'price'));

    foreach ($offers as $i => $offer) {
        // First turn each value into a number from 0 to 1, so that rupees,
        // stars and credibility can be added together fairly.
        // Price: the cheapest seller gets 1 and the most expensive gets 0.
        $price = $highest > $lowest ? ($highest - $offer['price']) / ($highest - $lowest) : 1;
        $rating = $offer['rating'] / 5;
        $credibility = $useCredibility ? $offer['credibility']['middle'] / 100 : 0;

        $points = [
            'price' => $price * $weights['price'],
            'rating' => $rating * $weights['rating'],
            'credibility' => $credibility * $weights['credibility'],
        ];
        $offers[$i]['points'] = $points;
        $offers[$i]['score'] = array_sum($points);
    }

    // Highest score first
    usort($offers, fn($a, $b) => $b['score'] <=> $a['score']);
    return $offers;
}

// One plain sentence that explains the winner
function explain_first($ranked)
{
    $first = $ranked[0];
    if (count($ranked) === 1) {
        return 'It is the only seller we have for this exact product.';
    }

    $cheapest = $first;
    foreach ($ranked as $offer) {
        if ($offer['price'] < $cheapest['price']) {
            $cheapest = $offer;
        }
    }

    $extra = $first['price'] - $cheapest['price'];
    $text = $extra > 0
        ? 'It costs ' . npr($extra) . ' more than the cheapest seller'
        : 'It has the lowest price';

    if (!has_all_estimates($ranked)) {
        return $text . '. Review estimates are missing, so only price and star rating count.';
    }
    if ($extra > 0 && $first['credibility']['middle'] > $cheapest['credibility']['middle']) {
        return $text . ', with fewer warning signs in its reviews.';
    }
    return $text . '. Its reviews show ' . strtolower($first['credibility']['label']) . '.';
}
