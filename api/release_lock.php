<?php
include 'db.php';

$article_id = isset($_POST['article_id']) ? intval($_POST['article_id']) : 0;
$user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;

if (!$article_id || !$user_id) {
    echo json_encode(['status' => 'error', 'message' => 'Missing parameters']);
    exit;
}

// Only release if this user holds the lock
$stmt = $conn->prepare("SELECT lock_user_id FROM articles WHERE id=?");
$stmt->bind_param("i", $article_id);
$stmt->execute();
$stmt->bind_result($lock_user_id);
$stmt->fetch();
$stmt->close();

if ($lock_user_id == $user_id) {
    $stmt = $conn->prepare("UPDATE articles SET lock_user_id=NULL, lock_expires_at=NULL WHERE id=?");
    $stmt->bind_param("i", $article_id);
    $stmt->execute();
    $stmt->close();
    echo json_encode(['status' => 'ok', 'message' => 'Lock released']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'You do not hold the lock']);
}
?>
