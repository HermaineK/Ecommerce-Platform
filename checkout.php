<?php
include 'includes/db_connect.php';
session_start();

$user_id = $_SESSION['user_id'] ?? 1; // temporary fallback for testing

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Safely retrieve POST values
    $product_name = $_POST['product_name'] ?? '';
    $product_image = $_POST['product_image'] ?? '';
    $price = $_POST['price'] ?? '';
    $quantity = $_POST['quantity'] ?? 1;

    if (!empty($product_name) && !empty($price)) {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO orders (user_id, product_name, product_image, price, status, order_date)
                VALUES (?, ?, ?, ?, 'pending', NOW())
            ");
            $stmt->execute([$user_id, $product_name, $product_image, $price]);

            // Redirect to purchase history
            header("Location: purchase_history.php");
            exit();
        } catch (PDOException $e) {
            echo "Error placing order: " . $e->getMessage();
        }
    } else {
        echo "Missing required fields!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Checkout - YouthConnect</title>
<link rel="stylesheet" href="assets/css/checkout.css">
<link rel="stylesheet" href="assets/css/learn.css">
<script src="assets/js/home.js" defer></script>
</head>
<body>

<!-- Sidebar -->
<!-- Sidebar -->
<div id="sidebar" class="sidebar">
  <button id="closeSidebar" class="close-btn">✖</button>
  <h3>Menu</h3>
  <ul>
    <li><a href="profile.php">Profile</a></li>
    <li><a href="learn.php">Resources & Learning</a></li>
    <li><a href="wishlist.php">Favourites</a></li>
    <li><a href="cart.php">Get / Buy History</a></li>
  </ul>
  <div class="lang-selector">
    <label for="lang">Language:</label>
    <select id="lang">
      <option value="en">English</option>
      <option value="af">Afrikaans</option>
      <option value="kj">Oshiwambo</option>
      <option value="hz">Herero</option>
    </select>
  </div>
</div>



<!-- Header -->
<header class="header">
  <button id="openSidebar" class="sidebar-btn">☰</button>
  <h2>Checkout</h2>
</header>

<!-- Checkout Container -->
<main class="checkout-container">
  <h2>Billing & Shipping Details</h2>
  <form class="checkout-form" action="purchase_history.php" method="POST">
    <div class="input-group">
      <label for="fullName">Full Name</label>
      <input type="text" id="fullName" name="fullName" required>
    </div>
    <div class="input-group">
      <label for="email">Email</label>
      <input type="email" id="email" name="email" required>
    </div>
    <div class="input-group">
      <label for="phone">Phone Number</label>
      <input type="tel" id="phone" name="phone" required>
    </div>
    <div class="input-group">
      <label for="address">Shipping Address</label>
      <textarea id="address" name="address" rows="3" required></textarea>
    </div>

    <h2>Order Summary</h2>
    <div class="order-summary">
      <?php if(!empty($cart_items)): ?>
        <?php 
        $total = 0;
        foreach($cart_items as $item): 
          $total += $item['price'] * $item['quantity'];
        ?>
        <div class="order-item">
          <p><?= htmlspecialchars($item['product_name']) ?> x <?= $item['quantity'] ?></p>
          <p>$<?= number_format($item['price'] * $item['quantity'],2) ?></p>
        </div>
        <?php endforeach; ?>
        <div class="order-total">
          <strong>Total: $<?= number_format($total,2) ?></strong>
        </div>
      <?php else: ?>
        <p>Your cart is empty.</p>
      <?php endif; ?>
    </div>

    <h2>Payment Method</h2>
    <div class="input-group">
      <select name="paymentMethod" required>
        <option value="">Select Payment Method</option>
        <option value="card">Credit/Debit Card</option>
        <option value="paypal">PayPal</option>
        <option value="cod">Cash on Delivery</option>
      </select>
    </div>

    <button type="submit" class="place-order-btn">Place Order</button>
  </form>
</main>

<!-- Bottom Navigation -->
<nav class="bottom-nav">
  <a href="home.php" class="nav-item">🏠<br>Home</a>
  <a href="learn.php" class="nav-item">📘<br>Resources</a>
  <a href="wishlist.php" class="nav-item">❤️<br>Favourites</a>
  <a href="cart.php" class="nav-item">🛍️<br>History</a>
  <a href="profile.php" class="nav-item">👤<br>Profile</a>
</nav>

</body>
</html>
