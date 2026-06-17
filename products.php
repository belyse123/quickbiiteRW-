<?php
session_start();
require_once '/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: /login.php");
    exit;
}

$message = '';

// Delete product
if (isset($_GET['delete'])) {
    $del = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $del->execute([(int)$_GET['delete']]);
    header("Location: products.php?msg=deleted");
    exit;
}

// Add product
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price       = (float)$_POST['price'];
    $category_id = (int)$_POST['category_id'];

    $stmt = $pdo->prepare("INSERT INTO products 
        (name, description, price, category_id) VALUES (?,?,?,?)");
    $stmt->execute([$name, $description, $price, $category_id]);
    $message = 'Product added successfully!';
}

// Fetch products
$products = $pdo->query("SELECT p.*, c.name as category_name 
    FROM products p 
    JOIN categories c ON p.category_id = c.id 
    ORDER BY p.created_at DESC")->fetchAll(PDO::FETCH_ASSOC);

// Fetch categories
$categories = $pdo->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products – Admin</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="admin-body">

<div class="admin-layout">
    <aside class="sidebar">
        <div class="sidebar-logo">🍔 QuickBite RW</div>
        <nav class="sidebar-nav">
            <a href="/admin/dashboard.php">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="/admin/products.php" class="active">
                <i class="fas fa-burger"></i> Products
            </a>
            <a href="/admin/orders.php">
                <i class="fas fa-shopping-bag"></i> Orders
            </a>
            <a href="/index.php">
                <i class="fas fa-eye"></i> View Site
            </a>
            <a href="/logout.php">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </nav>
    </aside>

    <main class="admin-main">
        <div class="admin-header">
            <h1>Products</h1>
        </div>

        <?php if($message): ?>
        <div class="alert alert-success"><?= $message ?></div>
        <?php endif; ?>

        <?php if(isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
        <div class="alert alert-error">Product deleted.</div>
        <?php endif; ?>

        <!-- Add Product Form -->
        <div class="admin-card" style="margin-bottom:30px">
            <div class="card-header"><h3>Add New Product</h3></div>
            <form method="POST" class="admin-form">
                <div class="form-row">
                    <div class="form-group">
                        <label>Product Name *</label>
                        <input type="text" name="name" required placeholder="e.g. Chicken Burger">
                    </div>
                    <div class="form-group">
                        <label>Category *</label>
                        <select name="category_id" required>
                            <option value="">Select category</option>
                            <?php foreach($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>">
                                <?= htmlspecialchars($cat['name']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Price (RWF) *</label>
                        <input type="number" name="price" required placeholder="e.g. 3500">
                    </div>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="2" 
                              placeholder="Short description of the product"></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Add Product</button>
            </form>
        </div>

        <!-- Products Table -->
        <div class="admin-card">
            <div class="card-header"><h3>All Products (<?= count($products) ?>)</h3></div>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Available</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($products as $i => $p): ?>
                    <tr>
                        <td><?= $i+1 ?></td>
                        <td><?= htmlspecialchars($p['name']) ?></td>
                        <td><?= $p['category_name'] ?></td>
                        <td>RWF <?= number_format($p['price']) ?></td>
                        <td>
                            <span class="badge <?= $p['is_available'] ? 'badge-confirmed' : 'badge-cancelled' ?>">
                                <?= $p['is_available'] ? 'Yes' : 'No' ?>
                            </span>
                        </td>
                        <td>
                            <a href="/admin/products.php?delete=<?= $p['id'] ?>" 
                               class="btn-sm btn-danger"
                               onclick="return confirm('Delete this product?')">Delete</a>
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