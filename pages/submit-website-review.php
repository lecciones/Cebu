<?php
require_once dirname(__DIR__) . '/includes/auth.php';
require_once dirname(__DIR__) . '/includes/db.php';
require_login();
verify_csrf();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('/Cebu/index.php');
}

// We now only require the single overall rating and comment
$overallRating = (int)($_POST['rating'] ?? 0);
$comment = trim($_POST['review_text'] ?? '');

if ($overallRating < 1 || $overallRating > 5) {
    flash('error', 'Please select a 1–5 star rating.');
    redirect_to('/Cebu/pages/add-review.php');
}

if (mb_strlen($comment) < 5 || mb_strlen($comment) > 2000) {
    flash('error', 'Feedback must be between 5 and 2,000 characters.');
    redirect_to('/Cebu/pages/add-review.php');
}

// Insert the review. We set the unused category ratings to 0 or NULL 
// to satisfy the database schema.
try {
    $q = $pdo->prepare("
        INSERT INTO website_reviews (
            user_id, overall_rating, 
            navigation_rating, map_rating, ai_rating, transport_rating, 
            comment, status
        ) VALUES (?, ?, 0, 0, 0, 0, ?, 'pending')
    ");
    $q->execute([current_user()['user_id'], $overallRating, $comment]);
    
    // Success message and redirect to the profile so they see their contribution
    flash('success', 'Thank you! Your review is awaiting approval.');
    redirect_to('/Cebu/pages/profile.php');
    
} catch (Throwable $e) {
    flash('error', 'Could not save your review. Please try again.');
    redirect_to('/Cebu/pages/add-review.php');
}