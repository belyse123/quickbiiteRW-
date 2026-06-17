<?php require_once 'header.php'; ?>

<?php
if (!isset($_SESSION['user_id']) || !isset($_GET['order_id'])) {
    header("Location: /index.php");
    exit;
}

$order_id = (int)$_GET['order_id'];
$user_id  = $_SESSION['user_id'];

// Fetch order
$stmt = $pdo->prepare("SELECT o.*, u.full_name, u.email 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    WHERE o.id = ? AND o.user_id = ?");
$stmt->execute([$order_id, $user_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    header("Location: /index.php");
    exit;
}

// Fetch order items
$items = $pdo->prepare("SELECT oi.*, p.name 
    FROM order_items oi 
    JOIN products p ON oi.product_id = p.id 
    WHERE oi.order_id = ?");
$items->execute([$order_id]);
$orderItems = $items->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>Order Confirmed! 🎉</h1>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="confirmation-box">

            <!-- Success Message -->
            <div class="confirmation-header">
                <div class="success-icon">✅</div>
                <h2>Thank you, <?= htmlspecialchars($order['full_name']) ?>!</h2>
                <p>Your order has been placed successfully. We'll deliver it soon!</p>
                <div class="order-badge">Order #<?= str_pad($order_id, 5, '0', STR_PAD_LEFT) ?></div>
            </div>

            <!-- Order Details -->
            <div class="confirmation-details">
                <div class="detail-group">
                    <h4>Delivery Address</h4>
                    <p><?= htmlspecialchars($order['delivery_address']) ?></p>
                </div>
                <div class="detail-group">
                    <h4>Phone</h4>
                    <p><?= htmlspecialchars($order['phone']) ?></p>
                </div>
                <div class="detail-group">
                    <h4>Status</h4>
                    <span class="status-badge"><?= ucfirst($order['status']) ?></span>
                </div>
                <div class="detail-group">
                    <h4>Order Date</h4>
                    <p><?= date('d M Y, H:i', strtotime($order['created_at'])) ?></p>
                </div>
            </div>

            <!-- Order Items -->
            <div class="confirmation-items">
                <h4>Items Ordered</h4>
                <?php foreach($orderItems as $item): ?>
                <div class="checkout-item">
                    <span><?= htmlspecialchars($item['name']) ?> x<?= $item['quantity'] ?></span>
                    <span>RWF <?= number_format($item['unit_price'] * $item['quantity']) ?></span>
                </div>
                <?php endforeach; ?>
                <div class="checkout-item total">
                    <span><strong>Total Paid</strong></span>
                    <span><strong>RWF <?= number_format($order['total_amount']) ?></strong></span>
                </div>
            </div>

            <!-- Actions -->
            <div class="confirmation-actions">
                <a href="/menu.php" class="btn btn-primary">Order More Food</a>
                <a href="/index.php" class="btn btn-outline">Back to Home</a>
            </div>

        </div>
    </div>
</section>

<?php require_once 'footer.php'; ?>