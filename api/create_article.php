<?php
include 'db.php';

$title = isset($_POST['title']) ? $_POST['title'] : '';
$content = isset($_POST['content']) ? $_POST['content'] : '';
$author_id = isset($_POST['author_id']) ? intval($_POST['author_id']) : 0;
$coauthors = isset($_POST['coauthors']) ? $_POST['coauthors'] : array(); // array of emails from multi-select

// Insert article securely
$stmt = $conn->prepare("INSERT INTO articles (title, content, author_id) VALUES (?, ?, ?)");
$stmt->bind_param("ssi", $title, $content, $author_id);
$stmt->execute();
$article_id = $stmt->insert_id;
$stmt->close();

if (!is_array($coauthors)) {
    $coauthors = array();
}
foreach ($coauthors as $email) {
    $email = trim($email);
    if ($email == '') continue;
    // Secure user lookup
    $user_stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
    $user_stmt->bind_param("s", $email);
    $user_stmt->execute();
    $user_result = $user_stmt->get_result();
    $user = $user_result->fetch_assoc();
    $user_stmt->close();
    if ($user) {
        $uid = $user['id'];
        // Secure co-author insert
        $co_stmt = $conn->prepare("INSERT INTO article_coauthors (article_id, user_id) VALUES (?, ?)");
        $co_stmt->bind_param("ii", $article_id, $uid);
        $co_stmt->execute();
        $co_stmt->close();
    }
}
header('Location: ../edit_article.php?id=' . $article_id);
?>
