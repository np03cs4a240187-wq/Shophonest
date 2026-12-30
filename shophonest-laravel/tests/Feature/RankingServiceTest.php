<?php

namespace Tests\Feature;

use App\Services\RankingService;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RankingServiceTest extends TestCase
{
    // Computers can store decimals slightly inexactly, so allow a tiny difference
    private const TINY = 0.0001;

    /**
     * The worked example from the literature review.
     *
     * @param  array{price: int, rating: int, credibility: int}  $weights
     */
    #[DataProvider('literatureReviewExample')]
    public function test_literature_review_example(array $weights, string $first, float $scoreA, float $scoreB): void
    {
        $offers = [
            ['seller' => 'A', 'price' => 2000, 'rating' => 4, 'credibility' => 60],
            ['seller' => 'B', 'price' => 2500, 'rating' => 4, 'credibility' => 90],
        ];

        $ranked = (new RankingService)->rank($offers, $weights);
        $scores = array_column($ranked, 'score', 'seller');

        $this->assertSame($first, $ranked[0]['seller']);
        $this->assertEqualsWithDelta($scoreA, $scores['A'], self::TINY);
        $this->assertEqualsWithDelta($scoreB, $scores['B'], self::TINY);
    }

    /** @return array<string, array<int, mixed>> */
    public static function literatureReviewExample(): array
    {
        return [
            // A = 1 x 90 + 0.6 x 10 = 96, B = 0.8 x 90 + 0.9 x 10 = 81
            'price 90, credibility 10' => [['price' => 90, 'rating' => 0, 'credibility' => 10], 'A', 96, 81],
            // A = 1 x 50 + 0.6 x 50 = 80, B = 0.8 x 50 + 0.9 x 50 = 85
            'price 50, credibility 50' => [['price' => 50, 'rating' => 0, 'credibility' => 50], 'B', 80, 85],
        ];
    }

    public function test_each_weight_set_adds_up_to_100(): void
    {
        $this->assertSame(['balanced', 'price', 'credibility'], array_keys(RankingService::WEIGHTS));

        foreach (RankingService::WEIGHTS as $weights) {
            $this->assertSame(100, array_sum($weights));
        }
    }

    public function test_credibility_is_not_used_when_one_seller_has_no_estimate(): void
    {
        $offers = [
            ['seller' => 'A', 'price' => 2000, 'rating' => 4, 'credibility' => null],
            ['seller' => 'B', 'price' => 2500, 'rating' => 5, 'credibility' => 90],
        ];

        $ranked = (new RankingService)->rank($offers, RankingService::WEIGHTS['price']);

        // Weights 60 and 20 become 75 and 25
        // A = 1 x 75 + 0.8 x 25 = 95, B = 0.8 x 75 + 1 x 25 = 85
        $this->assertSame(['A', 'B'], array_column($ranked, 'seller'));
        $this->assertEqualsWithDelta(95, $ranked[0]['score'], self::TINY);
        $this->assertEqualsWithDelta(85, $ranked[1]['score'], self::TINY);
        $this->assertEqualsWithDelta(0, $ranked[0]['points']['credibility'], self::TINY);
        $this->assertEqualsWithDelta(0, $ranked[1]['points']['credibility'], self::TINY);
    }

    public function test_empty_list_returns_an_empty_list(): void
    {
        $this->assertSame([], (new RankingService)->rank([], RankingService::WEIGHTS['balanced']));
    }

    public function test_one_seller_gets_points_and_a_score(): void
    {
        $offers = [['seller' => 'A', 'price' => 2000, 'rating' => 4, 'credibility' => 60]];

        $ranked = (new RankingService)->rank($offers, RankingService::WEIGHTS['balanced']);

        // 1 x 40 + 0.8 x 30 + 0.6 x 30 = 40 + 24 + 18 = 82
        $this->assertCount(1, $ranked);
        $this->assertEqualsWithDelta(40, $ranked[0]['points']['price'], self::TINY);
        $this->assertEqualsWithDelta(24, $ranked[0]['points']['rating'], self::TINY);
        $this->assertEqualsWithDelta(18, $ranked[0]['points']['credibility'], self::TINY);
        $this->assertEqualsWithDelta(82, $ranked[0]['score'], self::TINY);
    }
}
