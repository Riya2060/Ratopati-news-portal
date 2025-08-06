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

$error = '';
$success = '';

// Fetch existing post & author
$stmt = $pdo->prepare("SELECT p.*, a.name AS author_name FROM posts p LEFT JOIN authors a ON p.author_id = a.id WHERE p.id = ?");
$stmt->execute([$post_id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$post) {
    die("Post not found");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $author_name = trim($_POST['author_name']);

    // Image upload handling
    $newImageName = $post['image']; // default keep old image

    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $image = $_FILES['image'];
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];

        if (!in_array($image['type'], $allowedTypes)) {
            $error = "Only JPG, PNG, and GIF files are allowed.";
        } else {
            $uploadDir = '../assests/images/';
            $newImageName = uniqid() . '_' . basename($image['name']);
            $targetPath = $uploadDir . $newImageName;

            if (!move_uploaded_file($image['tmp_name'], $targetPath)) {
                $error = "Failed to upload image.";
            }
        }
    }

    if (!$error && $title && $content && $author_name) {
        try {
            $pdo->beginTransaction();

            // Update author
            $stmtAuthor = $pdo->prepare("UPDATE authors SET name = ? WHERE id = ?");
            $stmtAuthor->execute([$author_name, $post['author_id']]);

            // Update post, including image if changed
            $stmtPost = $pdo->prepare("UPDATE posts SET title = ?, content = ?, image = ? WHERE id = ?");
            $stmtPost->execute([$title, $content, $newImageName, $post_id]);

            $pdo->commit();
            $success = "Post updated successfully.";
            // Refresh post data after update
            $stmt->execute([$post_id]);
            $post = $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $pdo->rollBack();
            $error = "Database error: " . $e->getMessage();
        }
    } else if (!$error) {
        $error = "All fields are required.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Edit Post - Admin Panel</title>
  <style>
    /* Basic styling similar to your admin theme */
    body {
      font-family: Arial, sans-serif;
      background-color: #f5f5f5;
      margin: 0;
      display: flex;
    }
    .sidebar {
      width: 220px;
      background-color: #cc0000;
      color: white;
      height: 100vh;
      padding-top: 60px;
      position: fixed;
      top: 0; left: 0;
    }
    .sidebar a {
      display: block;
      padding: 14px 20px;
      color: white;
      text-decoration: none;
    }
    .sidebar a:hover {
      background-color: #b30000;
    }
    .navbar {
      height: 60px;
      background-color: white;
      border-bottom: 1px solid #ddd;
      position: fixed;
      top: 0; left: 220px; right: 0;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0 20px;
      z-index: 1000;
    }
    .navbar .logo {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .navbar img {
      height: 40px;
    }
    .navbar .logout-btn a {
      background-color: #cc0000;
      color: white;
      padding: 8px 14px;
      border-radius: 4px;
      text-decoration: none;
      font-weight: bold;
    }
    .main-content {
      margin-left: 220px;
      margin-top: 60px;
      padding: 30px;
      width: calc(100% - 220px);
    }
    h2 {
      color: #cc0000;
      margin-bottom: 20px;
    }
    form {
      background-color: white;
      padding: 25px;
      border-left: 6px solid #cc0000;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
      max-width: 700px;
    }
    label {
      display: block;
      margin-bottom: 6px;
      font-weight: bold;
    }
    input[type="text"],
    textarea {
      width: 100%;
      padding: 10px;
      margin-bottom: 16px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }
    textarea {
      height: 150px;
    }
    input[type="file"] {
      margin-bottom: 16px;
    }
    img.current-image {
      max-width: 200px;
      max-height: 150px;
      border: 1px solid #ccc;
      margin-bottom: 15px;
      display: block;
    }
    button {
      background-color: #cc0000;
      color: white;
      padding: 10px 16px;
      border: none;
      border-radius: 4px;
      font-weight: bold;
      cursor: pointer;
    }
    button:hover {
      background-color: #b30000;
    }
    .error {
      color: red;
      margin-bottom: 15px;
    }
    .success {
      color: green;
      margin-bottom: 15px;
    }
  </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
  <a href="dashboard.php">Dashboard</a>
  <a href="manage_users.php">Manage Users</a>
  <a href="manage_posts.php">Manage Posts</a>
  <a href="../index.php" target="_blank">Visit Website</a>
</div>

<!-- Navbar -->
<div class="navbar">
  <div class="logo">
    <img src="../assests/images/logo.png" alt="Ratopati Logo" />
    <h3>Ratopati News</h3>
  </div>
  <div class="logout-btn">
    <a href="../auth/logout.php">Logout</a>
  </div>
</div>

<!-- Main content -->
<div class="main-content">
  <h2>Edit Post</h2>

  <?php if ($error): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
  <?php endif; ?>

  <?php if ($success): ?>
    <p class="success"><?= htmlspecialchars($success) ?></p>
  <?php endif; ?>

  <form method="POST" enctype="multipart/form-data">
    <label for="title">Post Title</label>
    <input type="text" name="title" id="title" value="<?= htmlspecialchars($post['title']) ?>" required />

    <label for="content">Content</label>
    <textarea name="content" id="content" required><?= htmlspecialchars($post['content']) ?></textarea>

    <label for="author_name">Author Name</label>
    <input type="text" name="author_name" id="author_name" value="<?= htmlspecialchars($post['author_name']) ?>" required />

    <label>Current Image</label>
    <?php if (!empty($post['image'])): ?>
      <img src="../assests/images/<?= htmlspecialchars($post['image']) ?>" alt="Current Image" class="current-image" />
    <?php else: ?>
      <p>No image uploaded.</p>
    <?php endif; ?>

    <label for="image">Change Image (optional)</label>
    <input type="file" id="image" name="image" accept="image/*" />

    <button type="submit">Update Post</button>
  </form>
</div>

</body>
</html>
