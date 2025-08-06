<?php
require_once __DIR__ . '/../config/config.php';
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Fetch total posts
$stmtPosts = $pdo->query("SELECT COUNT(*) FROM posts");
$totalPosts = $stmtPosts->fetchColumn();

// Fetch total users
$stmtUsers = $pdo->query("SELECT COUNT(*) FROM users");
$totalUsers = $stmtUsers->fetchColumn();

// Fetch pending posts
$stmtPending = $pdo->query("SELECT COUNT(*) FROM posts WHERE status = 'pending'");
$pendingPosts = $stmtPending->fetchColumn();

// Fetch all posts for display
$posts = $pdo->query("SELECT id, title, created_at FROM posts ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);

// Fetch all users for display
$users = $pdo->query("SELECT id, username, email, role FROM users ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);

// Fetch pending posts details
$pendingPostsList = $pdo->query("SELECT id, title, created_at FROM posts WHERE status = 'pending' ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Admin Dashboard - Ratopati News</title>
  <style>
    /* --- same styling as before --- */
    * {
      margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif;
    }
    body {
      background-color: #f9f9f9;
      display: flex;
      min-height: 100vh;
      flex-direction: column;
    }
    .sidebar {
      width: 220px;
      background-color: #cc0000;
      color: white;
      padding-top: 60px;
      position: fixed;
      top: 0; left: 0; height: 100vh;
      z-index: 10;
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
    .navbar {
      position: fixed;
      top: 0; left: 220px; right: 0;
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
    .main-content {
      margin-left: 220px;
      margin-top: 60px;
      padding: 30px;
      width: 100%;
    }
    .main-content h1 {
      margin-bottom: 20px;
      color: #cc0000;
    }
    .cards {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
    }
    .card {
      flex: 1;
      min-width: 200px;
      background-color: white;
      padding: 20px;
      border-left: 6px solid #cc0000;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
      cursor: pointer;
      transition: transform 0.2s ease;
      user-select: none;
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 12px rgba(0,0,0,0.15);
    }
    .card h3 {
      margin-bottom: 10px;
      color: #cc0000;
    }
    .card p {
      color: #555;
      font-weight: bold;
      font-size: 1.2em;
    }
    /* Tables */
    table {
      margin-top: 40px;
      background-color: white;
      border-collapse: collapse;
      width: 100%;
      display: none; /* hidden by default */
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    th, td {
      border: 1px solid #ddd;
      padding: 10px 15px;
      text-align: left;
    }
    th {
      background-color: #cc0000;
      color: white;
    }
    tr:hover {
      background-color: #f1f1f1;
    }
  </style>

 <script>
  function toggleTable(id) {
    const tables = ['postsTable', 'usersTable', 'pendingTable'];
    tables.forEach(tableId => {
      const table = document.getElementById(tableId);
      if (tableId === id) {
        // Toggle clicked table
        if (table.style.display === 'table') {
          table.style.display = 'none';
        } else {
          table.style.display = 'table';
        }
      } else {
        // Hide other tables
        table.style.display = 'none';
      }
    });
  }
</script>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
  <h2>Admin Panel</h2>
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
  <h1>Welcome, Admin 👋</h1>
  <div class="cards">
    <div class="card" onclick="toggleTable('postsTable')">
      <h3>Total Posts</h3>
      <p><?php echo htmlspecialchars($totalPosts); ?> Articles Published</p>
    </div>
    <div class="card" onclick="toggleTable('usersTable')">
      <h3>Total Users</h3>
      <p><?php echo htmlspecialchars($totalUsers); ?> Registered Users</p>
    </div>
    <div class="card" onclick="toggleTable('pendingTable')">
      <h3>Pending Approvals</h3>
      <p><?php echo htmlspecialchars($pendingPosts); ?> Posts Waiting Review</p>
    </div>
  </div>

  <!-- Posts Table -->
  <table id="postsTable">
    <thead>
      <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Date Created</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($posts as $post) : ?>
      <tr>
        <td><?php echo htmlspecialchars($post['id']); ?></td>
        <td><?php echo htmlspecialchars($post['title']); ?></td>
        <td><?php echo date('F j, Y', strtotime($post['created_at'])); ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <!-- Users Table -->
  <table id="usersTable">
    <thead>
      <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Email</th>
        <th>Role</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($users as $user) : ?>
      <tr>
        <td><?php echo htmlspecialchars($user['id']); ?></td>
        <td><?php echo htmlspecialchars($user['username']); ?></td>
        <td><?php echo htmlspecialchars($user['email']); ?></td>
        <td><?php echo htmlspecialchars($user['role']); ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <!-- Pending Posts Table -->
  <table id="pendingTable">
    <thead>
      <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Date Created</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($pendingPostsList as $pending) : ?>
      <tr>
        <td><?php echo htmlspecialchars($pending['id']); ?></td>
        <td><?php echo htmlspecialchars($pending['title']); ?></td>
        <td><?php echo date('F j, Y', strtotime($pending['created_at'])); ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

</body>
</html>
