<?php
// Talks to the Python service.

// Sends review texts to Python and returns one score per text.
// Returns null if the service is switched off or gives a wrong answer.
function ask_model($texts)
{
    $request = curl_init(ML_URL);
    curl_setopt_array($request, [
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_POSTFIELDS => json_encode(['texts' => $texts]),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 1,
        CURLOPT_TIMEOUT => 10,
    ]);
    $answer = json_decode((string) curl_exec($request), true);

    if (!isset($answer['scores']) || count($answer['scores']) !== count($texts)) {
        return null;
    }
    return $answer['scores'];
}

// Scores the reviews that have no score yet and saves the results, so each
// review is only sent to Python once. If Python is off, the scores stay NULL
// and the website carries on with prices and ratings only.
function score_new_reviews($pdo)
{
    // The model has only learned English, so Nepali reviews are left out.
    $reviews = $pdo->query(
        "SELECT id, review_text FROM reviews
         WHERE suspicious_score IS NULL AND language = 'english'"
    )->fetchAll();

    if (!$reviews) {
        return true;
    }

    $scores = ask_model(array_column($reviews, 'review_text'));
    if ($scores === null) {
        return false;
    }

    $update = $pdo->prepare('UPDATE reviews SET suspicious_score = ? WHERE id = ?');
    foreach ($reviews as $i => $review) {
        $update->execute([$scores[$i], $review['id']]);
    }
    return true;
}
