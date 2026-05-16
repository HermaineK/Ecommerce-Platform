<?php
session_start();
include_once 'includes/session_check.php';
include_once 'includes/db_connect.php';

// Example: Fetch user purchase history
$user_id = $_SESSION['user_id'] ?? 1;

try {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $orders = $stmt->fetchAll();
} catch (Exception $e) {
    $orders = []; // fallback
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Get / Buy - YouthConnect</title>
<link rel="stylesheet" href="assets/css/home.css">
<script src="assets/js/home.js" defer></script>
<style>
/* Additional styles for Get page buttons */
.get-actions {
  display: flex;
  justify-content: space-around;
  margin: 20px 10px;
  flex-wrap: wrap;
}

.get-actions .action-card {
  background-color: #fbbc05;
  color: black;
  width: 120px;
  height: 120px;
  border-radius: 12px;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  margin: 10px;
  cursor: pointer;
  transition: transform 0.2s;
}

.get-actions .action-card:hover {
  transform: scale(1.05);
}

.get-actions .icon {
  font-size: 36px;
  margin-bottom: 10px;
}

.header h2 {
  font-size: 1.5rem;
  text-align: center;
  flex: 1; /* takes available space */
}
</style>
</head>
<body>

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
  <h2>Get / Buy</h2>
</header>

<!-- Featured Products -->
<section class="featured-products">
  <h2>Your Basket</h2>
  <div class="product-scroll">
    <!-- Hardcoded products -->
    <div class="product-card">
      <img src="assets/img/wireless_hp.png" alt="Product 1">
      <p>Wireless Headphones</p>
    </div>
    <div class="product-card">
      <img src="assets/img/hoodie.png" alt="Product 2">
      <p>Custom Hoodie</p>
    </div>
    <div class="product-card">
      <img src="assets/img/sports_shoes.png" alt="Product 3">
      <p>Sports Shoes</p>
    </div>
    <div class="product-card">
      <img src="assets/img/paintings.png" alt="Product 4">
      <p>Art Painting</p>
    </div>
    <div class="product-card">
      <img src="assets/img/smart_watch.png" alt="Product 5">
      <p>Smart Watch</p>
    </div>
  </div>
</section>

<!-- Action Buttons -->
<div class="get-actions">
  <div class="action-card">
    <div class="icon">📍</div>
    <span>Track Delivery</span>
  </div>
  <div class="action-card">
    <div class="icon">🛍️</div>
    <span>Purchases</span>
  </div>
  <div class="action-card">
    <div class="icon">💲</div>
    <span>Transaction History</span>
  </div>
</div>

<!-- Bottom Navbar -->
<nav class="bottom-nav">
  <a href="home.php" class="nav-item">🏠<br>Home</a>
  <a href="learn.php" class="nav-item">📘<br>Resources</a>
  <a href="wishlist.php" class="nav-item">❤️<br>Favourites</a>
  <a href="cart.php" class="nav-item">🛍️<br>History</a>
  <a href="profile.php" class="nav-item">👤<br>Profile</a>
</nav>

</body>
</html>
