<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Ratopati News</title>
<link rel="stylesheet" href="../assests/css/style.css" />
</head>
<body>

<nav class="navbar">
  <div class="nav-left">
    <div class="logo">Ratopati News</div>
  </div>

  <div class="nav-center">
    <ul>
      <li><a href="index.php">Home</a></li>
          <li><a href="category.php?id=1">Politics</a></li>
          <li><a href="category.php?id=2">Business</a></li>
          <li><a href="category.php?id=3">Technology</a></li>
           <li><a href="category.php?id=4">Sports</a></li>
      <li><a href="about.php">About</a></li>
    <li><a href="contact.php">Contact</a></li>
    </ul>
  </div>

  <?php session_start(); ?>
<div class="auth-buttons" style="display: flex; align-items: center; gap: 10px;">
    <?php if (isset($_SESSION["user_id"])): ?>
        <span style="color: white; font-weight: bold;">Hello, <?php echo htmlspecialchars($_SESSION["username"]); ?></span>

        <?php if (!empty($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <a href="../admin/dashboard.php" class="btn return-admin" style="background-color: white; color: red; padding: 6px 12px; border-radius: 5px; text-decoration: none; border: 1px solid red;">
                🔙 Admin Panel
            </a>
        <?php endif; ?>

        
        <a href="../auth/logout.php" class="btn logout-btn" style="background-color: white; color: red; padding: 6px 12px; border-radius: 5px; text-decoration: none; border: 1px solid red;">
            Logout
        </a>
    <?php else: ?>
        <div class="nav-right" style="display: flex; gap: 10px;">
            <button onclick="location.href='../auth/login.php'" style="background-color: white; color: red; padding: 6px 12px; border: 1px solid red; border-radius: 5px; cursor: pointer;">
                Login
            </button>
            <button onclick="location.href='../auth/register.php'" style="background-color: white; color: red; padding: 6px 12px; border: 1px solid red; border-radius: 5px; cursor: pointer;">
                Signup
            </button>
        </div>
    <?php endif; ?>
</div>

</nav>