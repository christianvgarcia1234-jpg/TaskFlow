<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>TaskFlow</title>
    <link rel="stylesheet" href="/TaskFlow/assets/css/style.css">
</head>
<body>
<div class="app-shell">
    <nav class="top-nav">
        <div class="logo">TaskFlow</div>
        <div class="nav-links">
            <?php if (isset($_SESSION["user_id"])): ?>
                <?php if ($_SESSION["role"] === "admin"): ?>
                    <a href="/TaskFlow/public/admin/dashboard.php">Admin Dashboard</a>
                    <a href="/TaskFlow/public/admin/users.php">Users</a>
                <?php endif; ?>
                <a href="/TaskFlow/public/admin/logout.php">Logout</a>
            <?php else: ?>
                <a href="/TaskFlow/public/index.php">Login</a>
            <?php endif; ?>
        </div>
    </nav>
    <main class="main-content">