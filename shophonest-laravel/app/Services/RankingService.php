<?php

namespace App\Services;

/**
 * Ranks the sellers of one product.
 *
 * Final score = price points + rating points + credibility points, out of 100.
 *
 * Prices must be above 0, and the price and rating weights can't both be 0.
 * Otherwise the code would divide by zero.
 */
class RankingService
{
    /** How many points each part can give. Each set adds up to 100. */
    public const WEIGHTS = [
        'balanced' => ['price' => 40, 'rating' => 30, 'credibility' => 30],
        'price' => ['price' => 60, 'rating' => 20, 'credibility' => 20],
        'credibility' => ['price' => 20, 'rating' => 20, 'credibility' => 60],
    ];

    /**
     * Gives every seller points and a score, and puts the highest score first.
     *
     * @param  array<int, array<string, mixed>>  $offers  each needs price, rating and credibility (null = no estimate)
     * @param  array{price: int, rating: int, credibility: int}  $weights
     * @return array<int, array<string, mixed>> the same offers with points and score added
     */
    public function rank(array $offers, array $weights): array
    {
        if ($offers === []) {
            return [];
        }

        $weights = $this->weightsToUse($offers, $weights);
        $lowestPrice = min(array_column($offers, 'price'));

        foreach ($offers as $i => $offer) {
            // Turn each value into a score from 0 to 1, then multiply by its weight
            $points = [
                'price' => $lowestPrice / $offer['price'] * $weights['price'],
                'rating' => $offer['rating'] / 5 * $weights['rating'],
                'credibility' => $offer['credibility'] / 100 * $weights['credibility'],
            ];

            $offers[$i]['points'] = $points;
            $offers[$i]['score'] = array_sum($points);
        }

        // Highest score first. Sellers with equal scores keep their original order.
        usort($offers, fn (array $a, array $b): int => $b['score'] <=> $a['score']);

        return $offers;
    }

    /**
     * If any seller has no credibility estimate, credibility is not used for anyone.
     * Its points are shared between price and rating, in proportion to their weights.
     *
     * @param  array<int, array<string, mixed>>  $offers
     * @param  array{price: int, rating: int, credibility: int}  $weights
     * @return array{price: int|float, rating: int|float, credibility: int}
     */
    public function weightsToUse(array $offers, array $weights): array
    {
        // The "true" makes it look for exactly null, so a credibility of 0 still counts
        if (! in_array(null, array_column($offers, 'credibility'), true)) {
            return $weights;
        }

        $total = $weights['price'] + $weights['rating'];

        return [
            'price' => 100 * $weights['price'] / $total,
            'rating' => 100 * $weights['rating'] / $total,
            'credibility' => 0,
        ];
    }
}
