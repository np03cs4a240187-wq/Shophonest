<?php
// Create an account
require_once 'includes/functions.php';

$errors = [];
$name = trim((string) ($_POST['name'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$password = (string) ($_POST['password'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();

    // The browser checks these too, but that can be switched off, so the server must check
    if ($name === '' || mb_strlen($name) > 100) {
        $errors[] = 'Enter your name.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Use a password with at least 8 characters.';
    }

    $statement = $pdo->prepare('SELECT id FROM users WHERE email = ?');
    $statement->execute([$email]);
    if ($statement->fetch()) {
        $errors[] = 'There is already an account with this email.';
    }

    if (!$errors) {
        // The first person to register becomes the admin. This is only for the demo.
        $userCount = $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
        $role = $userCount == 0 ? 'admin' : 'user';

        // Only the hash is stored. A hash can't be turned back into the password.
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $pdo->prepare('INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)')
            ->execute([$name, $email, $hash, $role]);

        set_message("Account created. You are registered as: $role. Please log in.");
        redirect('login.php');
    }
}

$pageTitle = 'Register';
require 'includes/header.php';
?>

<div class="page-width page">
    <form class="account-form" method="post">
        <h1>Create an account</h1>
        <p>You need one to save comparisons and flag reviews. Comparing is open to everyone.</p>
        <?php foreach ($errors as $error): ?>
            <p class="error" role="alert"><?= e($error) ?></p>
        <?php endforeach; ?>
        <?= csrf_field() ?>
        <label>Name <input name="name" value="<?= e($name) ?>" autocomplete="name" required></label>
        <label>Email <input type="email" name="email" value="<?= e($email) ?>" autocomplete="email" required></label>
        <label>Password, at least 8 characters
            <input type="password" name="password" minlength="8" autocomplete="new-password" required></label>
        <button class="button">Create account</button>
        <p>Already have one? <a href="login.php">Log in</a></p>
    </form>
</div>

<?php require 'includes/footer.php'; ?>
