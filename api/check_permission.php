<?php
include 'db.php';

$article_id = isset($_POST['article_id']) ? intval($_POST['article_id']) : 0;
$user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;

if (!$article_id || !$user_id) {
    echo json_encode(['status' => 'error', 'message' => 'Missing parameters']);
    exit;
}

// Check if user is author
$stmt = $conn->prepare("SELECT author_id FROM articles WHERE id=?");
$stmt->bind_param("i", $article_id);
$stmt->execute();
$stmt->bind_result($author_id);
$stmt->fetch();
$stmt->close();

if ($author_id == $user_id) {
    $is_authorized = true;
} else {
    // Check if user is co-author
    $stmt = $conn->prepare("SELECT 1 FROM article_coauthors WHERE article_id=? AND user_id=?");
    $stmt->bind_param("ii", $article_id, $user_id);
    $stmt->execute();
    $stmt->store_result();
    $is_authorized = $stmt->num_rows > 0;
    $stmt->close();
}

if (!$is_authorized) {
    echo json_encode(['status' => 'forbidden', 'message' => 'You are not an author or co-author of this article.']);
    exit;
}

// Check lock status
$stmt = $conn->prepare("SELECT lock_user_id, lock_expires_at FROM articles WHERE id=?");
$stmt->bind_param("i", $article_id);
$stmt->execute();
$stmt->bind_result($lock_user_id, $lock_expires_at);
$stmt->fetch();
$stmt->close();

$now = date('Y-m-d H:i:s');
$lock_expired = !$lock_expires_at || strtotime($lock_expires_at) < time();

if ($lock_user_id == $user_id || $lock_expired || !$lock_user_id) {
    // Grant lock to this user (or refresh if already locked by them)
    $new_expiry = date('Y-m-d H:i:s', time() + 300); // 5 minutes from now
    $stmt = $conn->prepare("UPDATE articles SET lock_user_id=?, lock_expires_at=? WHERE id=?");
    $stmt->bind_param("isi", $user_id, $new_expiry, $article_id);
    $stmt->execute();
    $stmt->close();
    echo json_encode(['status' => 'ok', 'lock_user_id' => $user_id, 'lock_expires_at' => $new_expiry]);
} else {
    // Locked by another user
    echo json_encode([
        'status' => 'locked',
        'message' => 'This article is currently being edited by another user.',
        'lock_user_id' => $lock_user_id,
        'lock_expires_at' => $lock_expires_at
    ]);
}
?>
