<?php
session_start();
require_once '../config/config.php';

if ($_POST['username'] && $_POST['password']) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Find user in database
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // Login successful
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
         if ($user['role'] === 'admin') {
                header("Location: ../admin/dashboard.php");
            } else {
                header("Location: ../index.php?success=Login successful!");
            }
            exit;
    } else {
        // Login failed
        header("Location: ../auth/login.php?error=Invalid username or password");
    }
} else {
    header("Location: ../auth/login.php?error=Please fill all fields");
}

exit();
?>
