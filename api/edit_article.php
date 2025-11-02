<?php
include 'db.php';
$id = $_POST['id'];
$title = $_POST['title'];
$content = $_POST['content'];
$conn->query("UPDATE articles SET title='$title', content='$content', lock_user_id=NULL, lock_expires_at=NULL WHERE id='$id'");
echo 'success';
?>
