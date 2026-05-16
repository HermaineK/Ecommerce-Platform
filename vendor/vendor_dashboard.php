<?php
session_start();
include_once 'includes/session_check.php';
include_once 'includes/db_connect.php';
include_once 'includes/header.php';

// Only vendors allowed
if ($_SESSION['user_role'] !== 'vendor') {
    header("Location: home.php");
    exit;
}

// Fetch vendor store
$stmt = $pdo->prepare("SELECT * FROM stores WHERE vendor_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$store = $stmt->fetch();

// Handle product CRUD actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $name = trim($_POST['name']);
    $desc = trim($_POST['description']);
    $price = floatval($_POST['price']);

    $image = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];
    $upload_dir = 'uploads/products/';

    if ($image) move_uploaded_file($tmp_name, $upload_dir . $image);

    $stmt = $pdo->prepare("INSERT INTO products (vendor_id, store_id, name, description, price, image) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$_SESSION['user_id'], $store['id'], $name, $desc, $price, $image]);
}

// Fetch vendor products
$stmt = $pdo->prepare("SELECT * FROM products WHERE vendor_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$products = $stmt->fetchAll();

// Fetch vendor orders
$stmt = $pdo->prepare("SELECT o.*, u.name AS customer_name, p.name AS product_name 
                       FROM orders o 
                       JOIN users u ON o.user_id = u.id 
                       JOIN products p ON o.product_id = p.id
                       WHERE p.vendor_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();
?>

<main class="vendor-dashboard">
    <h1>Welcome, <?= htmlspecialchars($_SESSION['user_name'] ?? 'Vendor') ?></h1>

    <!-- Store Info -->
    <?php if ($store): ?>
        <h2>Your Store: <?= htmlspecialchars($store['store_name']) ?></h2>
        <p><?= htmlspecialchars($store['description']) ?></p>
        <?php if ($store['logo']): ?>
            <img src="uploads/stores/<?= htmlspecialchars($store['logo']) ?>" alt="Store Logo" class="store-logo">
        <?php endif; ?>
    <?php else: ?>
        <p>You haven't created a store yet. <a href="create_store.php">Create your store</a></p>
    <?php endif; ?>

    <!-- Add Product -->
    <section class="add-product">
        <h2>Add New Product</h2>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="add_product" value="1">
            <label>Name:</label>
            <input type="text" name="name" required>
            <label>Description:</label>
            <textarea name="description" required></textarea>
            <label>Price (NAD):</label>
            <input type="number" name="price" step="0.01" required>
            <label>Image:</label>
            <input type="file" name="image" accept="image/*">
            <button type="submit" class="btn primary">Add Product</button>
        </form>
    </section>

    <!-- Manage Products -->
    <section class="vendor-products">
        <h2>Your Products</h2>
        <?php if ($products): ?>
            <ul>
                <?php foreach ($products as $p): ?>
                    <li><?= htmlspecialchars($p['name']) ?> - <?= $p['price'] ?> NAD</li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>No products yet.</p>
        <?php endif; ?>
    </section>

    <!-- Vendor Orders -->
    <section class="vendor-orders">
        <h2>Orders</h2>
        <?php if ($orders): ?>
            <ul>
                <?php foreach ($orders as $o): ?>
                    <li>
                        <?= htmlspecialchars($o['customer_name']) ?> ordered <?= htmlspecialchars($o['product_name']) ?> 
                        (Qty: <?= $o['quantity'] ?>) - Status: <?= $o['status'] ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>No orders yet.</p>
        <?php endif; ?>
    </section>
</main>

<?php include_once 'includes/footer.php'; ?>
