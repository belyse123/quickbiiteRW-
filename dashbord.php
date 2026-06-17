<?php
session_start();
require_once '/db.php';

// Check admin access
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: /login.php");
    exit;
}

// Stats
$totalOrders   = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalUsers    = $pdo->query("SELECT COUNT(*) FROM users WHERE role='customer'")->fetchColumn();
$totalRevenue  = $pdo->query("SELECT SUM(total_amount) FROM orders WHERE status != 'cancelled'")->fetchColumn();

// Recent Orders
$recentOrders = $pdo->query("SELECT o.*, u.full_name 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    ORDER BY o.created_at DESC 
    LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard – QuickBite RW</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="admin-body">

<!-- Admin Sidebar -->
<div class="admin-layout">
    <aside class="sidebar">
        <div class="sidebar-logo">🍔 QuickBite RW</div>
        <nav class="sidebar-nav">
            <a href="/admin/dashboard.php" class="active">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="/admin/products.php">
                <i class="fas fa-burger"></i> Products
            </a>
            <a href="/admin/orders.php">
                <i class="fas fa-shopping-bag"></i> Orders
            </a>
            <a href="/admin/users.php">
                <i class="fas fa-users"></i> Users
            </a>
            <a href="/index.php">
                <i class="fas fa-eye"></i> View Site
            </a>
            <a href="/logout.php">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="admin-main">
        <div class="admin-header">
            <h1>Dashboard</h1>
            <p>Welcome back, <?= htmlspecialchars($_SESSION['user_name']) ?>!</p>
        </div>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon" style="background:#fff3ee">🛍️</div>
                <div class="stat-info">
                    <h3><?= number_format($totalOrders) ?></h3>
                    <p>Total Orders</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background:#e8f5e9">🍔</div>
                <div class="stat-info">
                    <h3><?= number_format($totalProducts) ?></h3>
                    <p>Total Products</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background:#e3f2fd">👥</div>
                <div class="stat-info">
                    <h3><?= number_format($totalUsers) ?></h3>
                    <p>Customers</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background:#fce4ec">💰</div>
                <div class="stat-info">
                    <h3>RWF <?= number_format($totalRevenue ?? 0) ?></h3>
                    <p>Total Revenue</p>
                </div>
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="admin-card">
            <div class="card-header">
                <h3>Recent Orders</h3>
                <a href="/admin/orders.php" class="btn btn-primary">View All</a>
            </div>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($recentOrders as $order): ?>
                    <tr>
                        <td>#<?= str_pad($order['id'], 5, '0', STR_PAD_LEFT) ?></td>
                        <td><?= htmlspecialchars($order['full_name']) ?></td>
                        <td>RWF <?= number_format($order['total_amount']) ?></td>
                        <td><span class="badge badge-<?= $order['status'] ?>">
                            <?= ucfirst($order['status']) ?>
                        </span></td>
                        <td><?= date('d M Y', strtotime($order['created_at'])) ?></td>
                        <td>
                            <a href="/admin/orders.php?view=<?= $order['id'] ?>" 
                               class="btn-sm">View</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    </main>
</div>

</body>
</html>