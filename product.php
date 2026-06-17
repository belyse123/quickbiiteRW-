<?php require_once 'header.php'; ?>

<?php
// Get product ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch product
$stmt = $pdo->prepare("SELECT p.*, c.name as category_name 
    FROM products p 
    JOIN categories c ON p.category_id = c.id 
    WHERE p.id = ? AND p.is_available = 1");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    header("Location: /menu.php");
    exit;
}

// Fetch related products
$related = $pdo->prepare("SELECT * FROM products 
    WHERE category_id = ? AND id != ? AND is_available = 1 LIMIT 3");
$related->execute([$product['category_id'], $id]);
$relatedProducts = $related->fetchAll(PDO::FETCH_ASSOC);

// Handle Add to Cart
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['user_id'])) {
        header("Location: /auth/login.php");
        exit;
    }
    $quantity = (int)$_POST['quantity'];
    if ($quantity < 1) $quantity = 1;

    // Check if already in cart
    $check = $pdo->prepare("SELECT id, quantity FROM cart 
        WHERE user_id = ? AND product_id = ?");
    $check->execute([$_SESSION['user_id'], $id]);
    $existing = $check->fetch();

    if ($existing) {
        $update = $pdo->prepare("UPDATE cart SET quantity = quantity + ? WHERE id = ?");
        $update->execute([$quantity, $existing['id']]);
    } else {
        $insert = $pdo->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?,?,?)");
        $insert->execute([$_SESSION['user_id'], $id, $quantity]);
    }
    $message = 'success';
}
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <p><a href="/menu.php">Menu</a> / <?= htmlspecialchars($product['name']) ?></p>
    </div>
</section>

<!-- Product Detail -->
<section class="section">
    <div class="container">

        <?php if($message === 'success'): ?>
        <div class="alert alert-success">
            ✅ Item added to cart! <a href="/cart.php">View Cart</a>
        </div>
        <?php endif; ?>

        <div class="product-detail">
            <!-- Product Image -->
            <div class="product-detail-img">
                <img src="/assets/images/<?= $product['image'] ?? 'default.jpg' ?>" 
                     alt="<?= htmlspecialchars($product['name']) ?>">
            </div>

            <!-- Product Info -->
            <div class="product-detail-info">
                <span class="category-tag"><?= $product['category_name'] ?></span>
                <h1><?= htmlspecialchars($product['name']) ?></h1>
                <p class="product-description"><?= htmlspecialchars($product['description']) ?></p>
                <div class="price-large">RWF <?= number_format($product['price']) ?></div>

                <!-- Add to Cart Form -->
                <form method="POST" class="add-to-cart-form">
                    <div class="quantity-control">
                        <button type="button" onclick="changeQty(-1)">−</button>
                        <input type="number" name="quantity" id="qty" value="1" min="1" max="20">
                        <button type="button" onclick="changeQty(1)">+</button>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg">
                        🛒 Add to Cart
                    </button>
                </form>
            </div>
        </div>

        <!-- Related Products -->
        <?php if(count($relatedProducts) > 0): ?>
        <div class="related-section">
            <h2 class="section-title">You May Also Like</h2>
            <div class="products-grid">
                <?php foreach($relatedProducts as $rel): ?>
                <div class="product-card">
                    <div class="product-img">
                        <img src="/assets/images/<?= $rel['image'] ?? 'default.jpg' ?>" 
                             alt="<?= htmlspecialchars($rel['name']) ?>">
                    </div>
                    <div class="product-info">
                        <h3><?= htmlspecialchars($rel['name']) ?></h3>
                        <div class="product-footer">
                            <span class="price">RWF <?= number_format($rel['price']) ?></span>
                            <a href="/product.php?id=<?= $rel['id'] ?>" class="btn btn-outline">
                                View
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

    </div>
</section>

<?php require_once 'footer.php'; ?>