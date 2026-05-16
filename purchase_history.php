<?php
session_start();
include_once 'includes/db_connect.php';
include_once 'includes/session_check.php';

$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    header("Location: login.php");
    exit;
}

// Fetch purchases with product details
$stmt = $pdo->prepare("
    SELECT o.id AS order_id, o.total_price, o.status, o.created_at,
           oi.quantity, oi.price AS item_price,
           p.name AS product_name, p.image AS product_image
    FROM orders o
    JOIN order_items oi ON o.id = oi.order_id
    JOIN products p ON oi.product_id = p.id
    WHERE o.user_id = ?
    ORDER BY o.created_at DESC
");
$stmt->execute([$user_id]);
$purchases = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Purchase History</title>
  <link rel="stylesheet" href="assets/css/learn.css">
</head>
<body>

<header class="header">
  <h2>My Purchase History</h2>
</header>

<main class="home-container">
  <?php if (!empty($purchases)): ?>
      <div class="product-scroll">
        <?php foreach ($purchases as $item): ?>
          <div class="product-card">
            <img src="<?= htmlspecialchars($item['product_image'] ?? 'assets/img/default.png') ?>" alt="<?= htmlspecialchars($item['product_name']) ?>">
            <p><strong><?= htmlspecialchars($item['product_name']) ?></strong></p>
            <p>Qty: <?= htmlspecialchars($item['quantity']) ?></p>
            <p>Price: $<?= htmlspecialchars($item['item_price']) ?></p>
            <p>Status: <?= htmlspecialchars(ucfirst($item['status'])) ?></p>
            <p>Date: <?= htmlspecialchars($item['created_at']) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
  <?php else: ?>
      <p>You haven’t made any purchases yet.</p>
  <?php endif; ?>
</main>

<nav class="bottom-nav">
  <a href="home.php" class="nav-item">🏠<br>Home</a>
  <a href="learn.php" class="nav-item">📘<br>Resources</a>
  <a href="wishlist.php" class="nav-item">❤️<br>Favourites</a>
  <a href="cart.php" class="nav-item">🛍️<br>History</a>
  <a href="profile.php" class="nav-item">👤<br>Profile</a>
</nav>

</body>
</html>
