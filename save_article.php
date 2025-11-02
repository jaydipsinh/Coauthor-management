<?php
include 'api/db.php';
$id = $_POST['id'];
$title = $_POST['title'];
$content = $_POST['content'];
$conn->query("UPDATE articles SET title='$title', content='$content' WHERE id='$id'");
header('Location: edit_article.php?id=' . $id);
?>
