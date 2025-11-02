<?php
include 'api/db.php';
$articles = $conn->query("SELECT * FROM articles ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Articles</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<h1>Articles</h1>
<a href="create_article.php" class="btn">Create New Article</a>
<table>
<tr><th>ID</th><th>Title</th><th>Action</th></tr>
<?php while($a = $articles->fetch_assoc()): ?>
<tr>
    <td><?php echo $a['id']; ?></td>
    <td><?php echo htmlspecialchars($a['title']); ?></td>
    <td>
        <a href="view_article.php?id=<?php echo $a['id']; ?>">View</a> |
        <a href="edit_article.php?id=<?php echo $a['id']; ?>">Edit</a>
    </td>
</tr>
<?php endwhile; ?>
</table>
</body>
</html>
