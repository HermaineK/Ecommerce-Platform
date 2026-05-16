<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include 'db_connect.php'; // Database connection

// Fetch logged-in user's info
$user_id = $_SESSION['user_id'] ?? null;
$username = '';

if ($user_id) {
    $stmt = $conn->prepare("SELECT fullname, is_vendor FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($fullname, $is_vendor);
    $stmt->fetch();
    $username = $fullname ?? '';
    $stmt->close();
}
?>

<header class="top-header">
  <div class="left">
    <span class="sidebar-icon" id="sidebarToggle">☰</span>
    <input type="text" placeholder="Search products or services..." id="searchBar">
  </div>

  <div class="right">
    <?php if($user_id && $is_vendor): ?>
      <button onclick="location.href='vendor_dashboard.php'" class="store-btn">Store</button>
    <?php else: ?>
      <button onclick="location.href='create_store.php'" class="store-btn">Create Store</button>
    <?php endif; ?>

    <div class="categories-dropdown">
      <span>Categories ▼</span>
      <ul class="categories-menu">
        <?php
        // Example categories
        $categories = ['Tech','Books','Fashion','Art','Sports'];
        foreach($categories as $cat) {
            echo "<li>$cat</li>";
        }
        ?>
      </ul>
    </div>

    <select id="language">
      <option value="en">English</option>
      <option value="af">Afrikaans</option>
      <option value="os">Oshiwambo</option>
      <option value="ot">Otjiherero</option>
    </select>

    <label class="switch">
      <input type="checkbox" id="themeToggle">
      <span class="slider"></span>
    </label>
  </div>
</header>

<aside class="sidebar" id="sidebar">
  <button class="close-btn" id="closeSidebar">✖</button>
  <ul>
    <li><a href="home.php">Home</a></li>
    <li><a href="learn.php">Resources & Learning</a></li>
    <li><a href="wishlist.php">Favourites</a></li>
    <li><a href="cart.php">Get / Buy History</a></li>
    <li><a href="profile.php"><?php echo $username ?: 'Profile'; ?></a></li>
  </ul>
</aside>
