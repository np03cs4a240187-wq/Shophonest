<?php
// Top of every page. A page can set $pageTitle and $bodyClass before including this.
$message = $_SESSION['message'] ?? null;
unset($_SESSION['message']);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? 'Compare prices and reviews') ?> | ShopHonest</title>
    <link rel="icon" href="assets/img/logo.svg">
    <link rel="stylesheet" href="assets/vendor/bootstrap.min.css">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="<?= e($bodyClass ?? '') ?>">

<header class="site-header navbar navbar-expand-md">
    <div class="page-width">
        <a class="logo" href="index.php">
            <img src="assets/img/logo.svg" alt="" width="26" height="32"> ShopHonest
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                aria-controls="menu" aria-expanded="false" aria-label="Open menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <nav class="collapse navbar-collapse" id="menu">
            <a href="search.php">Browse</a>
            <a href="saved.php">Saved</a>
            <a href="about.php">How it works</a>
            <?php if (is_admin()): ?>
                <a href="admin.php">Admin</a>
            <?php endif; ?>
            <?php if (current_user()): ?>
                <a href="logout.php">Log out</a>
            <?php else: ?>
                <a href="login.php">Log in</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main>
<?php if ($message): ?>
    <div class="page-width"><p class="message" role="status"><?= e($message) ?></p></div>
<?php endif; ?>
