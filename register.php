<?php
session_start();
include 'includes/db_connect.php';

// Initialize variables
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validation
    if (!$fullname || !$phone || !$email || !$password || !$confirm_password) {
        $errors[] = "All fields are required.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address.";
    }
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }
    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }

    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $errors[] = "Email already registered.";
    }
    $stmt->close();

    // Insert user if no errors
    if (empty($errors)) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (fullname, phone, email, password) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $fullname, $phone, $email, $password_hash);

        if ($stmt->execute()) {
            $_SESSION['user_id'] = $stmt->insert_id;
            $_SESSION['username'] = $fullname;
            $stmt->close();
            header("Location: home.php");
            exit();
        } else {
            $errors[] = "Registration failed. Try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>YouthConnect | Sign Up</title>
  <link rel="stylesheet" href="assets/css/register.css">
</head>
<body>

<div class="header">
  <h1>Welcome to YouthConnect</h1>
  <p>Create your account and start connecting, selling, and learning!</p>
</div>

<div class="register-box">
  <form action="register.php" method="POST" class="register-form">
    <?php if (!empty($errors)): ?>
      <div class="error-box">
        <?php foreach ($errors as $err) echo "<p>$err</p>"; ?>
      </div>
    <?php endif; ?>

    <input type="text" name="fullname" placeholder="Full Name" required>
    <input type="text" name="phone" placeholder="Phone Number" required>
    <input type="email" name="email" placeholder="Email Address" required>
    <input type="password" name="password" placeholder="Password" required>
    <input type="password" name="confirm_password" placeholder="Confirm Password" required>
    <button type="submit" class="btn">Sign Up</button>
  </form>
</div>

<footer>
  <p>&copy; 2025 YouthConnect. All Rights Reserved.</p>
</footer>

<script src="assets/js/register.js"></script>
</body>
</html>
