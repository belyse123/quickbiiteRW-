<?php require_once 'header.php'; ?>

<?php
// Get selected category
$category_id = isset($_GET['category']) ? (int)$_GET['category'] : null;

// Fetch all categories
$categories = $pdo->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);

// Fetch products based on category filter
if ($category_id) {
    $stmt = $pdo->prepare("SELECT p.*, c.name as category_name 
        FROM products p 
        JOIN categories c ON p.category_id = c.id 
        WHERE p.is_available = 1 AND p.category_id = ?");
    $stmt->execute([$category_id]);
} else {
    $stmt = $pdo->query("SELECT p.*, c.name as category_name 
        FROM products p 
        JOIN categories c ON p.category_id = c.id 
        WHERE p.is_available = 1");
}
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>Our Menu</h1>
        <p>Fresh, fast and delicious food made for you</p>
    </div>
</section>

<!-- Menu Section -->
<section class="section">
    <div class="container">

        <!-- Category Filter -->
        <div class="filter-bar">
            <a href="/menu.php" class="filter-btn <?= !$category_id ? 'active' : '' ?>">All</a>
            <?php foreach($categories as $cat): ?>
            <a href="/menu.php?category=<?= $cat['id'] ?>" 
               class="filter-btn <?= $category_id == $cat['id'] ? 'active' : '' ?>">
                <?= htmlspecialchars($cat['name']) ?>
            </a>
            <?php endforeach; ?>
        </div>

        <!-- Products Grid -->
        <?php if(count($products) > 0): ?>
        <div class="products-grid">
            <?php foreach($products as $product): ?>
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
                        <a href="/product.php?id=<?= $product['id'] ?>" class="btn btn-primary">
                            View & Order
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <p>😕 No items found in this category.</p>
            <a href="/menu.php" class="btn btn-primary">View All</a>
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