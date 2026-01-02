<?php
require_once __DIR__ . '/config.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo SITE_NAME; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body style="font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f8fafc;">

<!-- Header / Navbar -->
<header style="background-color: #0b3d91; color: #fff; padding: 15px 0; box-shadow: 0 2px 8px rgba(0,0,0,0.1); position: sticky; top: 0; z-index: 1000;">
    <div style="max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; padding: 0 20px;">
        
        <!-- Brand Name -->
        <a href="index.php" style="color: #fff; text-decoration: none; font-size: 22px; font-weight: bold;">
            <?php echo SITE_NAME; ?>
        </a>

        <!-- Navigation -->
        <nav style="display: flex; align-items: center;">
            <a href="index.php" style="color: #fff; text-decoration: none; margin: 0 12px;">Home</a>
            <a href="planes.php" style="color: #fff; text-decoration: none; margin: 0 12px;">Fleet</a>
            <!-- <a href="inquiry.php" style="color: #fff; text-decoration: none; margin: 0 12px;">Inquiry</a> -->

            <?php if (!empty($_SESSION['user'])): ?>
                <a href="profile.php" style="color: #fff; text-decoration: none; margin: 0 12px;">Profile</a>
                <a href="logout.php" style="color: #fff; text-decoration: none; margin: 0 12px;">Logout</a>
            <?php else: ?>
                <a href="login.php" style="color: #fff; text-decoration: none; margin: 0 12px;">Login</a>
                <a href="register.php" style="color: #fff; text-decoration: none; margin: 0 12px;">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
