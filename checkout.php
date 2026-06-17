<?php require_once 'header.php'; ?>

<?php
// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: /login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch cart items
$stmt = $pdo->prepare("SELECT c.id as cart_id, c.quantity, 
    p.id as product_id, p.name, p.price, p.image
    FROM cart c 
    JOIN products p ON c.product_id = p.id
    WHERE c.user_id = ?");
$stmt->execute([$user_id]);
$cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Redirect if cart is empty
if (count($cartItems) === 0) {
    header("Location: /cart.php");
    exit;
}

// Calculate total
$subtotal = 0;
foreach ($cartItems as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}
$delivery = $subtotal >= 10000 ? 0 : 1000;
$total = $subtotal + $delivery;

// Fetch user info
$user = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$user->execute([$user_id]);
$userInfo = $user->fetch(PDO::FETCH_ASSOC);

// Handle Order Submission
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address = trim($_POST['delivery_address']);
    $phone   = trim($_POST['phone']);
    $notes   = trim($_POST['notes']);

    if (empty($address) || empty($phone)) {
        $error = 'Please fill in all required fields.';
    } else {
        // Create order
        $order = $pdo->prepare("INSERT INTO orders 
            (user_id, total_amount, delivery_address, phone, notes) 
            VALUES (?, ?, ?, ?, ?)");
        $order->execute([$user_id, $total, $address, $phone, $notes]);
        $order_id = $pdo->lastInsertId();

        // Insert order items
        $insertItem = $pdo->prepare("INSERT INTO order_items 
            (order_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)");
        foreach ($cartItems as $item) {
            $insertItem->execute([
                $order_id, 
                $item['product_id'], 
                $item['quantity'], 
                $item['price']
            ]);
        }

        // Clear cart
        $clear = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
        $clear->execute([$user_id]);

        // Redirect to confirmation
        header("Location: /confirmation.php?order_id=" . $order_id);
        exit;
    }
}
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>Checkout</h1>
        <p>Almost there! Fill in your delivery details.</p>
    </div>
</section>

<section class="section">
    <div class="container">

        <?php if($error): ?>
        <div class="alert alert-error"><?= $error ?></div>
        <?php endif; ?>

        <div class="checkout-layout">

            <!-- Delivery Form -->
            <div class="checkout-form">
                <h3>Delivery Information</h3>
                <form method="POST">
                    <div class="form-group">
                        <label>Full Name *</label>
                        <input type="text" name="full_name" 
                               value="<?= htmlspecialchars($userInfo['full_name']) ?>" 
                               readonly>
                    </div>
                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email" 
                               value="<?= htmlspecialchars($userInfo['email']) ?>" 
                               readonly>
                    </div>
                    <div class="form-group">
                        <label>Phone Number *</label>
                        <input type="text" name="phone" required 
                               placeholder="+250 700 000 000"
                               value="<?= htmlspecialchars($userInfo['phone'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Delivery Address *</label>
                        <textarea name="delivery_address" required rows="3" 
                                  placeholder="e.g. KG 123 St, Kigali, Gasabo"><?= htmlspecialchars($userInfo['address'] ?? '') ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Special Notes (Optional)</label>
                        <textarea name="notes" rows="2" 
                                  placeholder="Any special instructions for your order..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block btn-lg">
                        🛒 Place Order
                    </button>
                </form>
            </div>

            <!-- Order Summary -->
            <div class="cart-summary">
                <h3>Order Summary</h3>
                <?php foreach($cartItems as $item): ?>
                <div class="checkout-item">
                    <span><?= htmlspecialchars($item['name']) ?> x<?= $item['quantity'] ?></span>
                    <span>RWF <?= number_format($item['price'] * $item['quantity']) ?></span>
                </div>
                <?php endforeach; ?>
                <hr>
                <div class="summary-row">
                    <span>Subtotal</span>
                    <span>RWF <?= number_format($subtotal) ?></span>
                </div>
                <div class="summary-row">
                    <span>Delivery</span>
                    <span><?= $delivery === 0 ? 'FREE' : 'RWF 1,000' ?></span>
                </div>
                <div class="summary-row total">
                    <span>Total</span>
                    <span>RWF <?= number_format($total) ?></span>
                </div>
            </div>

        </div>
    </div>
</section>

<?php require_once 'footer.php'; ?>