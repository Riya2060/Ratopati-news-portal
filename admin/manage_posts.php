<?php
session_start();
require_once '../config/config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Access denied");
}

// Fetch posts from database
$stmt = $pdo->query("SELECT * FROM posts ORDER BY created_at DESC");
$posts = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Manage Posts - Admin Panel</title>
  <style>
    /* Reset & base */
    * {
      box-sizing: border-box;
    }
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      background-color: #f8f8f8;
      display: flex;
      min-height: 100vh;
    }

    /* Sidebar */
    .sidebar {
      width: 220px;
      background-color: #cc0000;
      color: white;
      padding-top: 60px;
      position: fixed;
      top: 0;
      left: 0;
      height: 100vh;
    }

    .sidebar h2 {
      text-align: center;
      font-size: 22px;
      margin-bottom: 30px;
    }

    .sidebar a {
      display: block;
      color: white;
      text-decoration: none;
      padding: 14px 20px;
      transition: background 0.3s;
    }

    .sidebar a:hover {
      background-color: #b30000;
    }

    /* Navbar */
    .navbar {
      position: fixed;
      top: 0;
      left: 220px;
      right: 0;
      height: 60px;
      background-color: white;
      border-bottom: 1px solid #ddd;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 20px;
      z-index: 1000;
    }

    .navbar .logo {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .navbar .logo img {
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

    .navbar .logout-btn a:hover {
      background-color: #b30000;
    }

    /* Main content */
    .main-content {
  margin-left: 220px;
  margin-top: 60px;
  padding: 30px;
  width: calc(100% - 220px); /* full width minus sidebar */
}

    /* Header inside main */
    .header {
      background-color: #cc0000;
      color: white;
      padding: 16px;
      text-align: center;
      border-radius: 4px 4px 0 0;
      margin-bottom: 10px;
    }

    /* Add New button */
    .add-btn {
      display: inline-block;
      background-color: #cc0000;
      color: white;
      padding: 10px 16px;
      margin-bottom: 20px;
      border: none;
      border-radius: 4px;
      text-decoration: none;
      font-weight: bold;
      transition: background 0.3s;
    }
    .add-btn:hover {
      background-color: #b30000;
    }

    /* Table styling */
    table {
      width: 100%;
      border-collapse: collapse;
      background-color: white;
      border-radius: 0 0 4px 4px;
      overflow: hidden;
      box-shadow: 0 0 5px rgba(0,0,0,0.1);
    }
    th, td {
      padding: 12px 14px;
      border-bottom: 1px solid #ccc;
      text-align: left;
    }
    th {
      background-color: #eee;
    }

    /* Action buttons */
    .action-btn {
      text-decoration: none;
      padding: 6px 12px;
      margin: 0 5px;
      border-radius: 4px;
      border: 1.5px solid;
      font-weight: 600;
      transition: background 0.3s, color 0.3s;
      cursor: pointer;
      display: inline-block;
    }

    .edit-btn {
      background-color: white;
      color: black;
      border-color: black;
    }
    .edit-btn:hover {
      background-color: black;
      color: white;
    }

    .delete-btn {
      background-color: white;
      color: #e60000;
      border-color: #e60000;
    }
    .delete-btn:hover {
      background-color: #e60000;
      color: white;
    }
  </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
  <h2>Admin Panel</h2>
  <a href="dashboard.php">Dashboard</a>
  <a href="manage_users.php">Manage Users</a>
  <a href="manage_posts.php" style="background-color: #b30000;">Manage Posts</a>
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
  <div class="header">
    <h2>Manage Posts</h2>
  </div>

  <a href="add.php" class="add-btn">+ Add New Post</a>

  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Author ID</th>
        <th>Created At</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if (count($posts) > 0): ?>
        <?php foreach ($posts as $post): ?>
          <tr>
            <td><?= $post['id'] ?></td>
            <td><?= htmlspecialchars($post['title']) ?></td>
            <td><?= $post['author_id'] ?></td>
            <td><?= $post['created_at'] ?></td>
            <td>
              <a href="edit.php?id=<?= $post['id'] ?>" class="action-btn edit-btn">Edit</a>
              <a href="delete.php?id=<?= $post['id'] ?>" class="action-btn delete-btn" onclick="return confirm('Are you sure you want to delete this post?');">Delete</a>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr>
          <td colspan="5">No posts found.</td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

</body>
</html>
