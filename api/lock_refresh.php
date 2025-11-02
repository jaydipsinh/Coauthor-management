<?php
include 'db.php';
$id = $_POST['id'];
$user_id = $_POST['user_id'];

$result = $conn->query("SELECT lock_user_id, lock_expires_at FROM articles WHERE id='$id'");
$row = $result->fetch_assoc();

if ($row['lock_user_id'] && $row['lock_user_id'] != $user_id && strtotime($row['lock_expires_at']) > time()) {
    echo json_encode(['status' => 'locked']);
    exit;
}

$conn->query("UPDATE articles SET lock_user_id='$user_id', lock_expires_at=DATE_ADD(NOW(), INTERVAL 5 MINUTE) WHERE id='$id'");
echo json_encode(['status' => 'ok']);
?>
