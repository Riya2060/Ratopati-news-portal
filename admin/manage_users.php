<?php
session_start();
require_once '../config/config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Access denied");
}

// Handle delete user request
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    if ($delete_id > 0) {
        // Prevent deleting self (optional)
        if ($delete_id != $_SESSION['user_id']) {
            $stmtDel = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmtDel->execute([$delete_id]);
            header("Location: manage_users.php?msg=User+deleted+successfully");
            exit;
        } else {
            $error = "You cannot delete your own account.";
        }
    }
}

// Fetch all users
$stmt = $pdo->prepare("SELECT id, username, email, role, created_at FROM users ORDER BY created_at DESC");
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

$msg = $_GET['msg'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Manage Users - Admin Panel</title>
  <style>
    /* Sidebar, navbar, and common styles */
    body {
      font-family: Arial, sans-serif;
      background-color: #f5f5f5;
      margin: 0;
      display: flex;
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
      color:#f5f5f5;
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
      background: white;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
      border-radius: 6px;
    }
    h2 {
      color: #cc0000;
      margin-bottom: 20px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }
    th, td {
      text-align: left;
      padding: 10px;
      border-bottom: 1px solid #ddd;
    }
    th {
      background-color: #f8f8f8;
    }
    a.btn {
      background-color: #cc0000;
      color: white;
      padding: 6px 12px;
      border-radius: 4px;
      text-decoration: none;
      font-weight: bold;
      margin-right: 6px;
      font-size: 14px;
    }
    a.btn:hover {
      background-color: #b30000;
    }
    .message {
      color: green;
      margin-bottom: 15px;
      font-weight: bold;
    }
    .error {
      color: red;
      margin-bottom: 15px;
      font-weight: bold;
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

<div class="main-content">
  <h2>Manage Users</h2>

  <?php if ($msg): ?>
    <p class="message"><?= htmlspecialchars($msg) ?></p>
  <?php endif; ?>

  <?php if (!empty($error)): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
  <?php endif; ?>

  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Email</th>
        <th>Role</th>
        <th>Created At</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($users): ?>
        <?php foreach ($users as $user): ?>
          <tr>
            <td><?= htmlspecialchars($user['id']) ?></td>
            <td><?= htmlspecialchars($user['username']) ?></td>
            <td><?= htmlspecialchars($user['email']) ?></td>
            <td><?= htmlspecialchars($user['role']) ?></td>
            <td><?= htmlspecialchars($user['created_at']) ?></td>
            <td>
              <a class="btn" href="edit_user.php?id=<?= $user['id'] ?>">Edit</a>
              <?php if ($user['id'] != $_SESSION['user_id']): // prevent self delete ?>
                <a class="btn" href="manage_users.php?delete_id=<?= $user['id'] ?>" onclick="return confirm('Are you sure to delete this user?');">Delete</a>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="6">No users found.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

</body>
</html>
