<?php
session_start();
include_once 'includes/session_check.php';
include_once 'includes/db_connect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>YouthConnect | Home</title>
  <link rel="stylesheet" href="assets/css/learn.css">
  <script src="assets/js/home.js" defer></script>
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
    <h2>Resources</h2>
  </header>

 

  <!-- Featured Products -->
  <section class="featured-products">
    <h2>Tutorials</h2>
    <div class="product-scroll">
      <div class="product-card">
        <img src="assets/img/1.png" alt="Product 1">
        <p>How to create your store</p>
      </div>
      <div class="product-card">
        <img src="assets/img/2.png" alt="Product 2">
        <p>How to customize your store</p>
      </div>
      <div class="product-card">
        <img src="assets/img/3.png" alt="Product 3">
        <p>Setting up delivery logistics for your store</p>
      </div>
      <div class="product-card">
        <img src="assets/img/4.png" alt="Product 4">
        <p>Customer service guide</p>
      </div>
      <div class="product-card">
        <img src="assets/img/5.png" alt="Product 5">
        <p>How to sell online</p>
      </div>
      <div class="product-card">
        <img src="assets/img/6.png" alt="Product 6">
        <p>How to checkout</p>
      </div>
    </div>
  </section>

  <!-- Recommended Products -->
  <section class="recommended-products">
    <h2>Workshops and Events</h2>
    <div class="product-scroll">
      <div class="product-card">
        <img src="assets/img/marketing_workshop.jpg" alt="Product 7">
        <p>Marketing Workshop</p>
      </div>
      <div class="product-card">
        <img src="assets/img/saas.jpg" alt="Product 8">
        <p>Saas Event</p>
      </div>
      <div class="product-card">
        <img src="assets/img/cc.jpg" alt="Product 9">
        <p>Content Creator Event</p>
      </div>
      <div class="product-card">
        <img src="assets/img/mentor.jpg" alt="Product 10">
        <p>Mentorship Session</p>
      </div>
      <div class="product-card">
        <img src="assets/img/funding.jpg" alt="Product 11">
        <p>Funding Workshop</p>
      </div>
      <div class="product-card">
        <img src="assets/img/startup.jpg" alt="Product 12">
        <p>Start-Up Workshop</p>
      </div>
    </div>
  </section>

  <!-- Bottom Navbar -->
  <nav class="bottom-nav">
    <a href="home.php" class="nav-item">🏠<br>Home</a>
    <a href="learn.php" class="nav-item">📘<br>Resources</a>
    <a href="wishlist.php" class="nav-item">❤️<br>Favourites</a>
    <a href="cart.php" class="nav-item">🛍️<br>Get</a>
    <a href="profile.php" class="nav-item">👤<br>Profile</a>
  </nav>

</body>
</html>
