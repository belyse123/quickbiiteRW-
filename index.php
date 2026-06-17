<?php require_once 'header.php'; ?>

<?php
// Fetch categories
$categories = $pdo->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);

// Fetch featured products
$featured = $pdo->query("SELECT p.*, c.name as category_name 
    FROM products p 
    JOIN categories c ON p.category_id = c.id 
    WHERE p.is_available = 1 
    LIMIT 6")->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-content">
        <h1>quickbite rw & Fresh Food <br><span>Delivered in Kigali</span></h1>
        <p>Order your favorite meals from QuickBite RW and get them delivered hot to your door.</p>
        <a href="/menu.php" class="btn btn-primary btn-lg">Order Now 🍔</a>

    </div>

</section>

<!-- Categories Section -->
<section class="categories section">
    <div class="container">
        <h2 class="section-title">Browse Categories</h2>
        <div style="display:flex; flex-direction:row; flex-wrap:wrap; justify-content:center; gap:20px; margin-bottom:35px;">
            <?php foreach($categories as $cat): ?>
            <a href="/menu.php?category=<?= $cat['id'] ?>" 
               style="background:#f5f5f5; border-radius:15px; padding:25px 15px; text-align:center; width:140px; text-decoration:none; color:#333;">
                <?php
                $icons = [
                    'Burgers' => '🍔',
                    'Pizza' => '🍕',
                    'Drinks' => '🥤',
                    'Local Dishes' => '🍲'
                ];
                $icon = $icons[$cat['name']] ?? '🍽️';
                ?>
                <div style="font-size:2.5rem; margin-bottom:10px;"><?= $icon ?></div>
                <p><?= htmlspecialchars($cat['name']) ?></p>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="featured section">
    <div class="container">
        <h2 class="section-title">Featured Items</h2>
        <div class="products-grid">
            <?php foreach($featured as $product): ?>
            <div class="product-card">
                <div class="product-img">
                    <img src="/assets/images/<?= $product['image'] ?? 'default.jpg' ?>" 
                         alt="<?= htmlspecialchars($product['name']) ?>">
                </div>
                <div class="product-info">
                    <span class="category-tag"><?= $product['category_name'] ?></span>
                    <h3><?= htmlspecialchars($product['name']) ?></h3>
                    <p><?= htmlspecialchars($product['description']) ?></p>
                    <div class="product-footer">
                        <span class="price">RWF <?= number_format($product['price']) ?></span>
                        <a href="/product.php?id=<?= $product['id'] ?>" class="btn btn-primary">Order</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Banner -->
<section class="banner">
    <div class="container">
        <h2>Free Delivery in Kigali! 🚀</h2>
        <p>Order above RWF 10,00 and get free delivery anywhere in Kigali.</p>
        <a href="menu.php" class="btn btn-white">See Full Menu</a>
    </div>
</section>

<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <h3>🍔 QuickBite RW</h3>
                <p>Quickbit RW, fresh, and delicious food delivered to your doorstep in Kigali.</p>
            </div>
            <div>
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="/index.php">Home</a></li>
                    <li><a href="menu.php">Menu</a></li>
                    <li><a href="/cart.php">Cart</a></li>
                    <li><a href="contact.php">Contact us</a></li>
                </ul>
            </div>
            <div>
                <h4>Contact Us</h4>
                <p><i class="fas fa-phone"></i> +250 781866918</p>
                <p><i class="fas fa-envelope"></i> info@quickbiterw.com</p>
                <p><i class="fas fa-map-marker-alt"></i> Kigali, Rwanda</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 QuickBite RW. All rights reserved.</p>
        </div>
    </div>
</footer>

<script src="/main.js"></script>
<html>
    <head>
        <link rel="stylesheet" href="style.css">
        
    </head>
</html>