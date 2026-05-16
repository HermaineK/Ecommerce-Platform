<?php
session_start();
include_once 'includes/session_check.php';
include_once 'includes/db_connect.php';

// Example: fetch user info
$user_id = $_SESSION['user_id'] ?? 1;

try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
} catch (Exception $e) {
    $user = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Profile - YouthConnect</title>
<link rel="stylesheet" href="assets/css/home.css">
<script src="assets/js/profile.js" defer></script>
<style>
/* Profile page specific styles */
.header h2 {
  font-size: 1.5rem;
  text-align: center;
  flex: 1; /* takes available space */
}

.profile-container {
  max-width: 500px;
  margin: 20px auto;
  background: #fff;
  padding: 20px;
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
  text-align: center; /* centre h2 and content */
}

.profile-container h2 {
  text-align: center;
  margin-bottom: 20px;
}

/* Profile picture frame */
.profile-pic-frame {
  width: 120px;
  height: 120px;
  border-radius: 50%;
  border: 2px solid #fbbc05;
  margin: 0 auto 15px auto;
  overflow: hidden;
  background-color: #eee;
}

.profile-pic-frame img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.profile-container label {
  display: block;
  margin-bottom: 5px;
  font-weight: bold;
  text-align: left;
}

.profile-container input, 
.profile-container select {
  width: 100%;
  padding: 10px;
  margin-bottom: 15px;
  border-radius: 8px;
  border: 1px solid #ccc;
}

.profile-container button {
  width: 100%;
  padding: 12px;
  background-color: #fbbc05;
  border: none;
  border-radius: 8px;
  font-size: 16px;
  cursor: pointer;
}

.profile-container button:hover {
  background-color: #e0a800;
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
  <h2>User Profile</h2>
</header>

<!-- Profile Form -->
<main class="profile-container">
  <h2>Profile</h2>

  <!-- Profile Picture -->
  <div class="profile-pic-frame">
    <img id="profilePic" src="<?= htmlspecialchars($user['profile_pic'] ?? 'assets/img/pfp.jpg') ?>" alt="Profile Picture">
  </div>

  <form id="profileForm" action="update_profile.php" method="POST" enctype="multipart/form-data">
    <input type="file" name="profile_pic" id="profilePicInput" accept="image/*" style="display:none;">

    <label for="fullname">Full Name</label>
    <input type="text" id="fullname" name="fullname" value="<?= htmlspecialchars($user['fullname'] ?? '') ?>" readonly>

    <label for="role">User Role</label>
    <select id="role" name="role" disabled>
      <option value="buyer" <?= ($user['role'] ?? '') === 'buyer' ? 'selected' : '' ?>>Buyer</option>
      <option value="vendor" <?= ($user['role'] ?? '') === 'vendor' ? 'selected' : '' ?>>Vendor</option>
      <option value="both" <?= ($user['role'] ?? '') === 'both' ? 'selected' : '' ?>>Both</option>
    </select>

    <label for="phone">Phone Number</label>
    <input type="tel" id="phone" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" readonly>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>" readonly>

    <button type="button" id="editBtn">Edit Profile</button>
    <button type="submit" id="updateBtn" style="display:none;">Update Profile</button>
  </form>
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
