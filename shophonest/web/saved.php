<?php
// The logged-in user's saved products and searches
require_once 'includes/functions.php';
require_login();

$userId = current_user()['id'];

$statement = $pdo->prepare(
    'SELECT products.*, MIN(offers.price) AS lowest, COUNT(offers.id) AS sellers
     FROM saved_products
     JOIN products ON products.id = saved_products.product_id
     JOIN offers ON offers.product_id = products.id
     WHERE saved_products.user_id = ?
     GROUP BY products.id'
);
$statement->execute([$userId]);
$products = $statement->fetchAll();

$statement = $pdo->prepare('SELECT * FROM saved_searches WHERE user_id = ? ORDER BY id DESC');
$statement->execute([$userId]);
$searches = $statement->fetchAll();

$pageTitle = 'Saved';
require 'includes/header.php';
?>

<div class="page-width page">
    <h1>Saved by <?= e(current_user()['name']) ?></h1>

    <h2 class="small-heading">Comparisons</h2>
    <?php if (!$products): ?>
        <p>Nothing here yet. Open a product and choose “Save this product”.</p>
    <?php endif; ?>
    <?php foreach ($products as $product): ?>
        <div class="saved-row">
            <a href="product.php?id=<?= $product['id'] ?>"><strong><?= e($product['name']) ?></strong>, <?= e($product['variant']) ?></a>
            <span>From <?= npr($product['lowest']) ?>, <?= $product['sellers'] ?> sellers</span>
            <form method="post" action="save.php">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= $product['id'] ?>">
                <button class="text-button" name="action" value="remove_product">Remove</button>
            </form>
        </div>
    <?php endforeach; ?>

    <h2 class="small-heading">Searches</h2>
    <?php if (!$searches): ?>
        <p>Nothing here yet. Run a search and choose “Save this search”.</p>
    <?php endif; ?>
    <?php foreach ($searches as $search): ?>
        <div class="saved-row">
            <a href="search.php?<?= e($search['query']) ?>"><strong><?= e($search['label']) ?></strong></a>
            <form method="post" action="save.php">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= $search['id'] ?>">
                <button class="text-button" name="action" value="remove_search">Remove</button>
            </form>
        </div>
    <?php endforeach; ?>
</div>

<?php require 'includes/footer.php'; ?>
