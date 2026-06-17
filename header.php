<?php
session_start();
require_once __DIR__ . '/db.php';

// Count cart items
$cartCount = 0;
if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT SUM(quantity) FROM cart WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $cartCount = $stmt->fetchColumn() ?? 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuickBite RW</title>
    <link rel="stylesheet" href="/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<nav class="navbar">
    <div class="container">
        <a href="/index.php" class="logo">
            🍔 <span>QuickBite</span> RW
        </a>
        <ul class="nav-links">
            <li><a href="/index.php">Home</a></li>
            <li><a href="/menu.php">Menu</a></li>
            <li><a href="/about.php">About Us</a></li>
            <li><a href="/contact.php">Contact Us</a></li>
        </ul>
        <div class="nav-actions">
            <a href="/cart.php" class="cart-icon">
                <i class="fas fa-shopping-cart"></i>
                <?php if($cartCount > 0): ?>
                    <span class="cart-badge"><?= $cartCount ?></span>
                <?php endif; ?>
            </a>
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="logout.php" class="btn btn-outline">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-primary">Login</a>
            <?php endif; ?>
        </div>
        <div class="hamburger" id="hamburger">
            <i class="fas fa-bars"></i>
        </div>
    </div>
</nav>