<?php
include 'api/db.php';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$stmt = $conn->prepare("SELECT * FROM articles WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$article = $stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
<title>View Article</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<h2><?php echo htmlspecialchars($article['title']); ?></h2>
<div><?php echo nl2br(htmlspecialchars($article['content'])); ?></div>
<a href="index.php">Back to list</a>
</body>
</html>
