<?php
session_start();
include_once 'includes/session_check.php';
include_once 'includes/db_connect.php';

// Fetch user store info
$user_id = $_SESSION['user_id'] ?? 1;
$stmt = $pdo->prepare("SELECT * FROM stores WHERE user_id = ?");
$stmt->execute([$user_id]);
$store = $stmt->fetch();

// If no store found, redirect to create_store
if (!$store) {
    header("Location: create_store.php");
    exit();
}

// Example: Fetch sales, orders, and top products (hardcoded for demo)
$sales_data = [
    'dates' => ['2025-10-01','2025-10-05','2025-10-10','2025-10-15','2025-10-20'],
    'sales' => [150, 200, 100, 250, 300]
];

$orders_summary = [
    'pending' => 5,
    'completed' => 20,
    'total' => 25
];

$top_products = [
    ['name' => 'Wireless Headphones', 'sales' => 50, 'img' => 'assets/img/wireless_hp.png'],
    ['name' => 'Custom Hoodie', 'sales' => 30, 'img' => 'assets/img/custom_hoodie.png'],
    ['name' => 'Sports Shoes', 'sales' => 25, 'img' => 'assets/img/sports_shoes.png'],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Store Dashboard - YouthConnect</title>
<link rel="stylesheet" href="assets/css/learn.css" />
<script src="https://cdn.jsdelivr.net/npm/chart.js" defer></script>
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
  <h2>Store Management</h2>
</header>

<!-- Main Content -->
<main class="vendor-container">

  <!-- Sales Report -->
  <section class="sales-report">
    <h3>Sales Report</h3>
    <canvas id="salesChart"></canvas>
  </section>

  <!-- Orders Summary -->
  <section class="orders-summary">
    <h3>Orders Summary</h3>
    <table>
      <thead>
        <tr>
          <th>Status</th>
          <th>Count</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>Pending</td>
          <td><?= $orders_summary['pending'] ?></td>
        </tr>
        <tr>
          <td>Completed</td>
          <td><?= $orders_summary['completed'] ?></td>
        </tr>
        <tr>
          <td>Total Orders</td>
          <td><?= $orders_summary['total'] ?></td>
        </tr>
      </tbody>
    </table>
  </section>

  <!-- Top Selling Products -->
  <section class="top-products">
    <h3>Top Selling Products</h3>
    <div class="product-scroll">
      <?php foreach ($top_products as $product): ?>
        <div class="product-card">
          <img src="<?= htmlspecialchars($product['img']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" />
          <p><?= htmlspecialchars($product['name']) ?></p>
          <p>Sold: <?= $product['sales'] ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

</main>

<!-- Bottom Navbar -->
<nav class="bottom-nav">
  <a href="home.php" class="nav-item">🏠<br>Home</a>
  <a href="learn.php" class="nav-item">📘<br>Resources</a>
  <a href="wishlist.php" class="nav-item">❤️<br>Favourites</a>
  <a href="cart.php" class="nav-item">🛍️<br>Get</a>
  <a href="profile.php" class="nav-item">👤<br>Profile</a>
</nav>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const ctx = document.getElementById('salesChart').getContext('2d');
  new Chart(ctx, {
    type: 'line',
    data: {
      labels: <?= json_encode($sales_data['dates']) ?>,
      datasets: [{
        label: 'Sales ($)',
        data: <?= json_encode($sales_data['sales']) ?>,
        backgroundColor: 'rgba(251, 188, 5, 0.2)',
        borderColor: 'rgba(0,0,0,1)',
        borderWidth: 2,
        fill: true,
        tension: 0.3,
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { display: false }
      },
      scales: { y: { beginAtZero: true } }
    }
  });
});
</script>

</body>
</html>
