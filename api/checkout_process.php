<?php
session_start();
include_once '../includes/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    echo json_encode(['error' => 'Not logged in']);
    exit;
}

$user_id = $_SESSION['user_id'];
$address = trim($_POST['address'] ?? '');

if (!$address) {
    http_response_code(400);
    echo json_encode(['error' => 'Address required']);
    exit;
}

// Fetch cart items
$stmt = $pdo->prepare("SELECT * FROM cart WHERE user_id = ?");
$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll();

if (!$cart_items) {
    http_response_code(400);
    echo json_encode(['error' => 'Cart is empty']);
    exit;
}

// Insert orders
foreach ($cart_items as $item) {
    $stmt = $pdo->prepare("INSERT INTO orders (user_id, product_id, quantity, address, status) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$user_id, $item['product_id'], $item['quantity'], $address, 'Pending']);
}

// Clear cart
$stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
$stmt->execute([$user_id]);

echo json_encode(['success' => true, 'message' => 'Order placed successfully']);
