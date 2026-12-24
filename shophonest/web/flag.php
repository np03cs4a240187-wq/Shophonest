<?php
// Saves a user's flag on a review. It has no page of its own.
require_once 'includes/functions.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}
check_csrf();

// Look the review up first, to check it exists and to know which page to return to
$statement = $pdo->prepare(
    'SELECT reviews.id, offers.product_id
     FROM reviews JOIN offers ON offers.id = reviews.offer_id
     WHERE reviews.id = ?'
);
$statement->execute([(int) ($_POST['review_id'] ?? 0)]);
$review = $statement->fetch();

if (!$review) {
    set_message('That review no longer exists.');
    redirect('index.php');
}

$reasons = ['Reads like an advert', 'Not about this product', 'Offensive or spam'];
$reason = in_array($_POST['reason'] ?? '', $reasons, true) ? $_POST['reason'] : $reasons[0];

// IGNORE does nothing if this user has already flagged this review
$pdo->prepare('INSERT IGNORE INTO review_flags (review_id, user_id, reason) VALUES (?, ?, ?)')
    ->execute([$review['id'], current_user()['id'], $reason]);

set_message('Thanks. An admin will look at that review.');
redirect('product.php?id=' . $review['product_id']);
