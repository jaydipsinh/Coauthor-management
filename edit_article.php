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
<title>Edit Article</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<h2>Edit Article</h2>
<form id="editForm">
    <input type="hidden" name="id" value="<?php echo $id; ?>">
    <label>Title:</label><br>
    <input type="text" name="title" value="<?php echo htmlspecialchars($article['title']); ?>"><br>
    <label>Content:</label><br>
    <textarea name="content"><?php echo htmlspecialchars($article['content']); ?></textarea><br>
    <button type="submit">Save</button>
</form>
<div id="msg"></div>
<a href="index.php">Back</a>
<script src="assets/script.js"></script>
<script>
let userId = parseInt(prompt('Enter your user ID (1=Zolly, 2=John):'));

// Permission check before allowing editing
fetch('api/check_permission.php', {
  method: 'POST',
  headers: {'Content-Type': 'application/x-www-form-urlencoded'},
  body: `article_id=<?php echo $id; ?>&user_id=${userId}`
})
.then(res => res.json())
.then(data => {
  if (data.status === 'ok') {
    startLockRefresh(<?php echo $id; ?>, userId);
  } else {
    alert(data.message || 'You do not have permission to edit this article.');
    document.querySelector('#editForm').style.display = 'none';
  }
});
</script>
</body>
</html>
