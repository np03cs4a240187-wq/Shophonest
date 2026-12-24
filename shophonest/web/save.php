<?php
// Saves or removes a product or a search. It has no page of its own.
require_once 'includes/functions.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('saved.php');
}
check_csrf();

$userId = current_user()['id'];
$action = $_POST['action'] ?? '';

if ($action === 'save_product') {
    // IGNORE skips the row if it is already saved, or if the product doesn't exist
    $pdo->prepare('INSERT IGNORE INTO saved_products (user_id, product_id) VALUES (?, ?)')
        ->execute([$userId, (int) $_POST['product_id']]);
    set_message('Product saved.');
}

if ($action === 'save_search') {
    $search = [
        'q' => mb_substr(trim((string) $_POST['q']), 0, 100),
        'category' => mb_substr((string) $_POST['category'], 0, 80),
        'budget' => (float) $_POST['budget'],
        'min_rating' => (float) $_POST['min_rating'],
        'min_credibility' => (int) $_POST['min_credibility'],
    ];
    $search = array_filter($search);   // removes the filters that were not used

    $label = trim(($search['q'] ?? '') . ' ' . ($search['category'] ?? '')) ?: 'Everything';
    if (isset($search['budget'])) $label .= ', up to ' . npr($search['budget']);
    if (isset($search['min_rating'])) $label .= ', ' . $search['min_rating'] . ' stars and up';
    if (isset($search['min_credibility'])) $label .= ', credibility ' . $search['min_credibility'] . ' and up';

    $pdo->prepare('INSERT INTO saved_searches (user_id, label, query) VALUES (?, ?, ?)')
        ->execute([$userId, mb_substr($label, 0, 200), http_build_query($search)]);
    set_message('Search saved.');
}

// "AND user_id = ?" makes sure people can only delete their own rows
if ($action === 'remove_product') {
    $pdo->prepare('DELETE FROM saved_products WHERE product_id = ? AND user_id = ?')
        ->execute([(int) $_POST['id'], $userId]);
}
if ($action === 'remove_search') {
    $pdo->prepare('DELETE FROM saved_searches WHERE id = ? AND user_id = ?')
        ->execute([(int) $_POST['id'], $userId]);
}

redirect('saved.php');
