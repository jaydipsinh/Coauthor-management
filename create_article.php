<?php
include 'api/db.php';
$users = $conn->query("SELECT id, email FROM users ORDER BY email ASC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Create Article</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<h2>Create Article</h2>
<form action="api/create_article.php" method="POST">
    <label>Title:</label><br>
    <input type="text" name="title" required><br>
    <label>Content:</label><br>
    <textarea name="content" required></textarea><br>
    <label>Co-Authors (hold Ctrl/Cmd to select multiple):</label><br>
    <select name="coauthors[]" multiple size="5">
        <?php while($u = $users->fetch_assoc()): ?>
            <option value="<?php echo htmlspecialchars($u['email']); ?>"><?php echo htmlspecialchars($u['email']); ?></option>
        <?php endwhile; ?>
    </select><br>
    <label>Your User ID:</label>
    <input type="number" name="author_id" value="1"><br>
    <button type="submit">Save</button>
</form>
<a href="index.php">Back to list</a>
</body>
</html>
