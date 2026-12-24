<?php
// Admin page: flagged reviews
require_once 'includes/functions.php';
require_login();

// Hiding the menu link is not enough, because anyone can type the address.
// The role has to be checked here on the server.
if (!is_admin()) {
    http_response_code(403);
    exit('Only an admin can open this page.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $reviewId = (int) ($_POST['review_id'] ?? 0);

    if (($_POST['action'] ?? '') === 'hide') {
        // The review is hidden, not deleted, so the decision can be undone in the database
        $pdo->prepare('UPDATE reviews SET is_hidden = 1 WHERE id = ?')->execute([$reviewId]);
        $status = 'hidden';
    } else {
        $status = 'kept';
    }
    $pdo->prepare("UPDATE review_flags SET status = ? WHERE review_id = ? AND status = 'open'")
        ->execute([$status, $reviewId]);

    set_message($status === 'hidden' ? 'Review hidden.' : 'Review kept.');
    redirect('admin.php');
}

$flags = $pdo->query(
    "SELECT review_flags.reason, users.name AS flagged_by, reviews.id AS review_id, reviews.review_text,
            reviews.suspicious_score, sellers.name AS seller, products.name AS product
     FROM review_flags
     JOIN users ON users.id = review_flags.user_id
     JOIN reviews ON reviews.id = review_flags.review_id
     JOIN offers ON offers.id = reviews.offer_id
     JOIN sellers ON sellers.id = offers.seller_id
     JOIN products ON products.id = offers.product_id
     WHERE review_flags.status = 'open'
     ORDER BY review_flags.created_at DESC"
)->fetchAll();

$pageTitle = 'Admin';
require 'includes/header.php';
?>

<div class="page-width page">
    <h1>Flagged reviews</h1>
    <p>The model score is only a hint. Read the review before you hide it.</p>

    <?php if (!$flags): ?>
        <p class="large">No open flags.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr><th>Review</th><th>Product and seller</th><th>Reason</th><th>Flagged by</th><th>Model score</th><th>Decision</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($flags as $flag): ?>
                        <tr>
                            <td><?= e($flag['review_text']) ?></td>
                            <td><?= e($flag['product']) ?><br><small><?= e($flag['seller']) ?></small></td>
                            <td><?= e($flag['reason']) ?></td>
                            <td><?= e($flag['flagged_by']) ?></td>
                            <td><?= $flag['suspicious_score'] ?? 'Not scored' ?></td>
                            <td>
                                <form method="post">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="review_id" value="<?= $flag['review_id'] ?>">
                                    <button class="text-button" name="action" value="hide">Hide</button>
                                    <button class="text-button" name="action" value="keep">Keep</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require 'includes/footer.php'; ?>
