<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flight Management System - Nepal</title>
    <link rel="stylesheet" href="<?php echo APP_ROOT; ?>assets/css/style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <header>
        <div class="container">
            <nav>
                <div class="logo">
                    <a href="<?php echo APP_ROOT; ?>public/index.php">✈️ Bird FMS</a>
                </div>
                <ul class="nav-links">
                    <li><a href="<?php echo APP_ROOT; ?>public/index.php">Home</a></li>
                    <li><a href="<?php echo APP_ROOT; ?>public/search.php">Search Flights</a></li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <?php if ($_SESSION['role'] === 'admin'): ?>
                            <li><a href="<?php echo APP_ROOT; ?>admin/index.php">Admin Panel</a></li>
                        <?php else: ?>
                            <li><a href="<?php echo APP_ROOT; ?>public/profile.php">My Bookings</a></li>
                        <?php endif; ?>
                        <li><a href="<?php echo APP_ROOT; ?>public/logout.php">Logout (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a></li>
                    <?php else: ?>
                        <li><a href="<?php echo APP_ROOT; ?>public/login.php" class="btn btn-primary">Login</a></li>
                        <li><a href="<?php echo APP_ROOT; ?>public/register.php">Register</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>
    <div class="container main-content">
        <?php if (isset($_SESSION['flash'])): ?>
            <div class="alert alert-<?php echo $_SESSION['flash']['type']; ?>">
                <?php 
                    echo $_SESSION['flash']['message']; 
                    unset($_SESSION['flash']);
                ?>
            </div>
        <?php endif; ?>
