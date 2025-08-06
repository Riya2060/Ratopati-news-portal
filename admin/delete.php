<?php
session_start();
require_once '../config/config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Access denied");
}

$post_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($post_id <= 0) {
    die("Invalid post ID");
}

// Optional: fetch author_id to delete later if needed
$stmt = $pdo->prepare("SELECT author_id FROM posts WHERE id = ?");
$stmt->execute([$post_id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    die("Post not found");
}

try {
    $pdo->beginTransaction();

    // Delete post
    $stmtDelete = $pdo->prepare("DELETE FROM posts WHERE id = ?");
    $stmtDelete->execute([$post_id]);

    // Optionally delete the author too (if orphaned and no other posts)
    $author_id = $post['author_id'];
    $stmtCheck = $pdo->prepare("SELECT COUNT(*) FROM posts WHERE author_id = ?");
    $stmtCheck->execute([$author_id]);
    if ($stmtCheck->fetchColumn() == 0) {
        $pdo->prepare("DELETE FROM authors WHERE id = ?")->execute([$author_id]);
    }

    $pdo->commit();
    header("Location: manage_posts.php?success=Post deleted");
    exit;
} catch (PDOException $e) {
    $pdo->rollBack();
    echo "Database error: " . $e->getMessage();
}
