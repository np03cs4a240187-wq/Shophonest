<?php
// Log in
require_once 'includes/functions.php';

$error = '';
$email = trim((string) ($_POST['email'] ?? ''));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();

    $statement = $pdo->prepare('SELECT * FROM users WHERE email = ?');
    $statement->execute([$email]);
    $user = $statement->fetch();

    // password_verify hashes the typed password and compares it with the stored hash
    if ($user && password_verify((string) ($_POST['password'] ?? ''), $user['password_hash'])) {
        // A new session id stops an attacker from reusing an old one (session fixation)
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => $user['id'], 'name' => $user['name'], 'role' => $user['role']];
        redirect('saved.php');
    }
    // The same message for both cases, so nobody can find out which emails have accounts
    $error = 'Wrong email or password.';
}

$pageTitle = 'Log in';
require 'includes/header.php';
?>

<div class="page-width page">
    <form class="account-form" method="post">
        <h1>Log in</h1>
        <?php if ($error): ?>
            <p class="error" role="alert"><?= e($error) ?></p>
        <?php endif; ?>
        <?= csrf_field() ?>
        <label>Email <input type="email" name="email" value="<?= e($email) ?>" autocomplete="email" required></label>
        <label>Password <input type="password" name="password" autocomplete="current-password" required></label>
        <button class="button">Log in</button>
        <p>No account yet? <a href="register.php">Create one</a></p>
    </form>
</div>

<?php require 'includes/footer.php'; ?>
