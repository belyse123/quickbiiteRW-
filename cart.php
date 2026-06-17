<?php require_once 'header.php'; 
?>

<?php
// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location:login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Handle Remove Item
if (isset($_GET['remove'])) {
    $stmt = $pdo->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
    $stmt->execute([(int)$_GET['remove'], $user_id]);
    header("Location: /cart.php");
    exit;
}

// Handle Update Quantity
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    foreach ($_POST['quantities'] as $cart_id => $qty) {
        $qty = (int)$qty;
        if ($qty < 1) $qty = 1;
        $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
        $stmt->execute([$qty, (int)$cart_id, $user_id]);
    }
    header("Location: /cart.php");
    exit;
}

// Fetch cart items
$stmt = $pdo->prepare("SELECT c.id as cart_id, c.quantity, 
    p.id as product_id, p.name, p.price, p.image
    FROM cart c 
    JOIN products p ON c.product_id = p.id
    WHERE c.user_id = ?");
$stmt->execute([$user_id]);
$cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate total
$total = 0;
foreach ($cartItems as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>🛒 Your Cart</h1>
    </div>
</section>

<section class="section">
    <div class="container">

        <?php if(count($cartItems) === 0): ?>
        <div class="empty-state">
            <p>😕 Your cart is empty.</p>
            <a href="/menu.php" class="btn btn-primary">Browse Menu</a>
        </div>

        <?php else: ?>
        <div class="cart-layout">

            <!-- Cart Items -->
            <div class="cart-items">
                <form method="POST">
                    <?php foreach($cartItems as $item): ?>
                    <div class="cart-item">
                        <div class="cart-item-img">
                            <img src="/assets/images/<?= $item['image'] ?? 'default.jpg' ?>" 
                                 alt="<?= htmlspecialchars($item['name']) ?>">
                        </div>
                        <div class="cart-item-info">
                            <h3><?= htmlspecialchars($item['name']) ?></h3>
                            <p class="price">RWF <?= number_format($item['price']) ?></p>
                        </div>
                        <div class="cart-item-qty">
                            <input type="number" 
                                   name="quantities[<?= $item['cart_id'] ?>]" 
                                   value="<?= $item['quantity'] ?>" 
                                   min="1" max="20">
                        </div>
                        <div class="cart-item-subtotal">
                            RWF <?= number_format($item['price'] * $item['quantity']) ?>
                        </div>
                        <a href="/cart.php?remove=<?= $item['cart_id'] ?>" 
                           class="cart-remove" title="Remove">✕</a>
                    </div>
                    <?php endforeach; ?>

                    <button type="submit" name="update_cart" class="btn btn-outline">
                        🔄 Update Cart
                    </button>
                </form>
            </div>

            <!-- Order Summary -->
            <div class="cart-summary">
                <h3>Order Summary</h3>
                <div class="summary-row">
                    <span>Subtotal</span>
                    <span>RWF <?= number_format($total) ?></span>
                </div>
                <div class="summary-row">
                    <span>Delivery</span>
                    <span><?= $total >= 10000 ? 'FREE' : 'RWF 1,000' ?></span>
                </div>
                <div class="summary-row total">
                    <span>Total</span>
                    <span>RWF <?= $total >= 10000 ? number_format($total) : number_format($total + 1000) ?></span>
                </div>
                <a href="/checkout.php" class="btn btn-primary btn-block">
                    Proceed to Checkout →
                </a>
                <a href="/menu.php" class="btn btn-outline btn-block" style="margin-top:10px">
                    Continue Shopping
                </a>
            </div>

        </div>
        <?php endif; ?>

    </div>
</section>

<?php require_once 'footer.php'; ?>
<html>
    <head>
        <link rel="stylesheet" href="style.css">
        
    </head>
</html>