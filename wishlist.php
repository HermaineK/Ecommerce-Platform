<?php
session_start();
include_once 'includes/session_check.php';
include_once 'includes/db_connect.php';

// Example: fetch favourite products for logged-in user
$user_id = $_SESSION['user_id'] ?? 1; // Replace 1 with actual session ID

try {
    $stmt = $pdo->prepare("SELECT * FROM favourites WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $favourites = $stmt->fetchAll();
} catch (Exception $e) {
    $favourites = []; // fallback if DB fails
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Favourites - YouthConnect</title>
  <link rel="stylesheet" href="assets/css/home.css">
  <script src="assets/js/home.js" defer></script>
  <style>
    .header h2 {
      font-family: "Poppins", sans-serif;
      flex: 1;
      text-align: center;
      margin: 0;
      font-weight: normal;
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
  <h2>Favourites</h2>

</header>

<!-- Content -->
<main class="home-container">
  <section class="featured-products">
    <h2>Your Favourites</h2>
    <div class="product-scroll">
      <?php
      if (!empty($favourites)) {
          foreach ($favourites as $fav) {
              echo '<div class="product-card">';
              echo '<img src="' . ($fav['image'] ?? 'assets/img/default.png') . '" alt="' . htmlspecialchars($fav['product_name']) . '">';
              echo '<p>' . htmlspecialchars($fav['product_name']) . '</p>';
              echo '</div>';
          }
      } else {
          // Hardcoded fallback products if DB empty
          $fallback = [
              ['product_name' => 'Wireless Headphones', 'image' => 'assets/img/wireless_hp.png'],
              ['product_name' => 'Custom Hoodie', 'image' => 'assets/img/hoodie.png'],
              ['product_name' => 'Sports Shoes', 'image' => 'assets/img/sports_shoes.png'],
          ];
          foreach ($fallback as $item) {
              echo '<div class="product-card">';
              echo '<img src="' . $item['image'] . '" alt="' . htmlspecialchars($item['product_name']) . '">';
              echo '<p>' . htmlspecialchars($item['product_name']) . '</p>';
              echo '</div>';
          }
      }
      ?>
    </div>
  </section>
</main>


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
