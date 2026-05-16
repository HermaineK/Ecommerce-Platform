<?php
session_start();
include_once 'includes/session_check.php';
include_once 'includes/db_connect.php';

// Initialize message variable to avoid undefined warnings
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'] ?? 1; // Replace with actual session user_id
    $storeName = $_POST['storeName'] ?? '';
    $description = $_POST['description'] ?? '';
    $businessType = $_POST['businessType'] ?? '';
    $businessField = $_POST['businessField'] ?? '';

    // Handle store logo upload
    if (isset($_FILES['storeLogo']) && $_FILES['storeLogo']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/stores/';
        $logoName = basename($_FILES['storeLogo']['name']);
        $targetPath = $uploadDir . $logoName;
        move_uploaded_file($_FILES['storeLogo']['tmp_name'], $targetPath);
    } else {
        $targetPath = ''; // Default if no image uploaded
    }

    // Insert store into DB
    try {
        $stmt = $pdo->prepare("
    INSERT INTO stores (user_id, store_name, description, business_type, business_field, logo)
    VALUES (?, ?, ?, ?, ?, ?)
");
$stmt->execute([$user_id, $storeName, $description, $businessType, $businessField, $targetPath]);

        $message = "Store created successfully!";
    } catch (Exception $e) {
        $message = "Error creating store: " . $e->getMessage();
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Store - YouthConnect</title>
    <link rel="stylesheet" href="assets/css/create_store.css">
</head>
<body>

    <!-- Header -->
    <header class="store-header">
        <button class="back-btn" onclick="history.back()">←</button>
        <h1>Create Store</h1>
    </header>

    <!-- Store Creation Form -->
    <main class="store-container">
        <div class="store-profile">
            <div class="profile-frame">
                <img id="previewImage" src="assets/img/default-store.png" alt="Store Logo Preview">
            </div>
            <label for="storeLogo" class="upload-label">Upload Store Logo</label>
            <input type="file" id="storeLogo" name="storeLogo" accept="image/*" onchange="previewLogo(event)">
        </div>

        <form class="store-form" action="create_store.php" method="POST" enctype="multipart/form-data">
            <div class="input-group">
                <label for="storeName">Shop Name</label>
                <input type="text" id="storeName" name="store_name" placeholder="Enter your shop name" required>
            </div>

            <div class="input-group">
                <label for="storeDesc">Description</label>
                <textarea id="storeDesc" name="description" placeholder="Tell us about your shop..." rows="4" required></textarea>
            </div>

            <div class="input-group">
                <label for="businessType">Business Type</label>
                <select id="businessType" name="business_type" required>
                    <option value="">Select type</option>
                    <option value="Products">Products</option>
                    <option value="Services">Services</option>
                    <option value="Both">Both</option>
                </select>
            </div>

            <!-- NEW: Business Field -->
            <div class="input-group">
                <label for="businessField">Business Field</label>
                <input type="text" id="businessField" name="business_field" placeholder="E.g., Technology, Fashion, Art" required>
            </div>

            <?php if ($message): ?>
  <p class="form-message"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>


            <button type="submit" class="create-btn">Create Store</button>
        </form>
    </main>

    <!-- Bottom Navigation -->
    <nav class="bottom-nav">
        <a href="home.php" class="nav-item">🏠<br>Home</a>
        <a href="learn.php" class="nav-item">📘<br>Resources</a>
        <a href="wishlist.php" class="nav-item">❤️<br>Favourites</a>
        <a href="cart.php" class="nav-item">🛒<br>Get</a>
        <a href="profile.php" class="nav-item">👤<br>Profile</a>
    </nav>

    <script src="assets/js/create_store.js"></script>
</body>
</html>

