<?php
// Shows one credibility estimate as words, a 0 to 100 bar and a range.
// The page sets $credibility before including this file.
?>
<div class="scale">
    <?php if ($credibility === null): ?>
        <strong>Estimate unavailable</strong>
        <div class="scale-bar"></div>
        <small>Compare price and rating for now</small>
    <?php else: ?>
        <strong><?= e($credibility['label']) ?></strong>
        <div class="scale-bar">
            <span style="left: <?= $credibility['low'] ?>%; width: <?= $credibility['high'] - $credibility['low'] ?>%"></span>
        </div>
        <small>Estimate <?= $credibility['low'] ?>–<?= $credibility['high'] ?> of 100</small>
    <?php endif; ?>
</div>
