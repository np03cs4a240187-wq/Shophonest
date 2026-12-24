<?php
// Explains the estimates and the ranking to shoppers
require_once 'includes/functions.php';
require_once 'includes/ranking.php';

$pageTitle = 'How it works';
require 'includes/header.php';
?>

<div class="page-width page about">
    <h1>How the estimates work</h1>

    <h2 class="small-heading">Reviews</h2>
    <p>A computer model reads the words in each English review. It learned from examples of reviews written by people
        and reviews written by a computer, and it gives each new review a suspicious score from 0 to 1.
        At <?= SUSPICIOUS_LIMIT ?> or higher we label it “Potentially suspicious”.</p>
    <p>A seller's credibility is 100 minus the average suspicious score of its reviews, out of 100. We show a range instead
        of one number. The fewer reviews a seller has, the wider the range.</p>

    <h2 class="small-heading">Ranking</h2>
    <p>Each seller gets points for price, star rating and review credibility. You choose what matters most:</p>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Your choice</th><th>Price</th><th>Star rating</th><th>Review credibility</th></tr></thead>
            <tbody>
                <?php foreach (PRIORITY_NAMES as $key => $name): ?>
                    <tr>
                        <td><?= $name ?></td>
                        <td><?= WEIGHTS[$key]['price'] ?></td>
                        <td><?= WEIGHTS[$key]['rating'] ?></td>
                        <td><?= WEIGHTS[$key]['credibility'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <h2 class="small-heading" id="limits">Where they can be wrong</h2>
    <ul>
        <li>The model only sees words. It can't know who wrote a review or whether they bought the product.</li>
        <li>A short, happy, honest review can look suspicious. A careful dishonest one can look fine.</li>
        <li>Romanized Nepali reviews are not scored, because the model has only learned English.</li>
        <li>The cheapest seller is not automatically a trustworthy one.</li>
    </ul>
    <p>If the review service is switched off, we show prices and star ratings only. We never make up an estimate.</p>
</div>

<?php require 'includes/footer.php'; ?>
