<?php
session_start();
require_once '../config/config.php';

// Check admin login
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Access denied");
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $author_name = trim($_POST['author_name'] ?? '');
    $image = $_FILES['image'] ?? null;

    if ($title && $content && $author_name && $image && $image['error'] === 0) {
        $imageName = uniqid() . '_' . basename($image['name']);
        $uploadDir = '../assests/images/';
        $targetPath = $uploadDir . $imageName;

        // Validate image type (optional)
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if (!in_array($image['type'], $allowedTypes)) {
            $error = "Only JPG, PNG, and GIF files are allowed.";
        } else {
            try {
                // Move uploaded image
                if (move_uploaded_file($image['tmp_name'], $targetPath)) {
                    $pdo->beginTransaction();

                    // Insert author
                    $stmtAuthor = $pdo->prepare("INSERT INTO authors (name) VALUES (?)");
                    $stmtAuthor->execute([$author_name]);
                    $author_id = $pdo->lastInsertId();

                    // Insert post
                    $stmtPost = $pdo->prepare("
                        INSERT INTO posts (title, content, image, author_id, created_at)
                        VALUES (?, ?, ?, ?, NOW())
                    ");
                    $stmtPost->execute([$title, $content, $imageName, $author_id]);

                    $pdo->commit();
                    $success = "Post added successfully!";
                } else {
                    $error = "Failed to upload image.";
                }
            } catch (PDOException $e) {
                $pdo->rollBack();
                $error = "Database error: " . $e->getMessage();
            }
        }
    } else {
        $error = "All fields including image are required.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add New Post</title>
    <style>
        body {
            font-family: Arial;
            padding: 30px;
        }
        form {
            width: 500px;
            margin: auto;
        }
        label {
            font-weight: bold;
            display: block;
            margin-top: 15px;
        }
        input[type="text"], textarea, input[type="file"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
        }
        button {
            margin-top: 20px;
            padding: 10px 20px;
            background: #cc0000;
            color: white;
            border: none;
            cursor: pointer;
        }
        .error {
            color: red;
            margin-bottom: 10px;
            text-align: center;
        }
        .success {
            color: green;
            margin-bottom: 10px;
            text-align: center;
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
    </style>
</head>
<body>

<h2 style="text-align:center;">Add New Post</h2>

<?php if ($error): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
<?php elseif ($success): ?>
    <p class="success"><?= htmlspecialchars($success) ?></p>
<?php endif; ?>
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



<form method="POST" enctype="multipart/form-data">
    <label for="title">Title <span style="color:red">*</span></label>
    <input type="text" id="title" name="title" required />

    <label for="content">Content <span style="color:red">*</span></label>
    <textarea id="content" name="content" rows="6" required></textarea>

    <label for="author_name">Author Name <span style="color:red">*</span></label>
    <input type="text" id="author_name" name="author_name" required />

    <label for="image">Feature Image <span style="color:red">*</span></label>
    <input type="file" id="image" name="image" accept="image/*" required />

    <button type="submit">Publish Post</button>
</form>

</body>
</html>