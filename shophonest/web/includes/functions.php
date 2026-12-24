<?php
// Every page includes this file first. It connects to the database,
// starts the session and holds the small helper functions.
require_once __DIR__ . '/config.php';

session_start();

try {
    $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $error) {
    exit('Cannot connect to the database. Start MySQL in XAMPP and import database/shophonest.sql.');
}

// Makes text safe to print in HTML. Without this, someone could save
// <script> code in their name and it would run in other people's browsers (XSS).
function e($text)
{
    return htmlspecialchars((string) $text, ENT_QUOTES);
}

function npr($amount)
{
    return 'NPR ' . number_format($amount);
}

// 4 becomes "Four", which reads better in headings
function number_word($number)
{
    $words = [1 => 'One', 'Two', 'Three', 'Four', 'Five', 'Six'];
    return $words[$number] ?? $number;
}

// Reads a text value from the address bar. Anything that isn't text becomes ''.
function get_text($name)
{
    $value = $_GET[$name] ?? '';
    return is_string($value) ? trim($value) : '';
}

function redirect($page)
{
    header("Location: $page");
    exit;
}

// Saves a message in the session so the next page can show it once
function set_message($text)
{
    $_SESSION['message'] = $text;
}


// Login helpers

function current_user()
{
    return $_SESSION['user'] ?? null;
}

function is_admin()
{
    return current_user() && current_user()['role'] === 'admin';
}

function require_login()
{
    if (!current_user()) {
        set_message('Please log in first.');
        redirect('login.php');
    }
}


// CSRF protection: each form carries a secret token from the session. Another
// website can't know the token, so it can't send forms in the user's name.

function csrf_field()
{
    if (empty($_SESSION['token'])) {
        $_SESSION['token'] = bin2hex(random_bytes(32));
    }
    return '<input type="hidden" name="token" value="' . $_SESSION['token'] . '">';
}

function check_csrf()
{
    $sent = $_POST['token'] ?? '';
    if (!is_string($sent) || !hash_equals($_SESSION['token'] ?? '', $sent) || $sent === '') {
        http_response_code(400);
        exit('This form has expired. Go back, refresh the page and try again.');
    }
}
