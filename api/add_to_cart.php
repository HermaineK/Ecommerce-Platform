<?php
session_start();
include_once '../includes/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    echo json_encode(['error' => 'Not logged in']);
    exit;
}

$user_id = $_SESSION['user_id'];
$product_id = $_POST['product_id'] ?? null;
$quantity = $_POST['quantity'] ?? 1;

if (!$product_id) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid product']);
    exit;
}

// Check if product already in cart
$stmt = $pdo->prepare("SELECT * FROM cart WHERE user_id = ? AND product_id = ?");
$stmt->execute([$user_id, $product_id]);
$item = $stmt->fetch();

if ($item) {
    // Update quantity
    $stmt = $pdo->prepare("UPDATE cart SET quantity = quantity + ? WHERE id = ?");
    $stmt->execute([$quantity, $item['id']]);
} else {
    // Add new item
    $stmt = $pdo->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
    $stmt->execute([$user_id, $product_id, $quantity]);
}

echo json_encode(['success' => true, 'message' => 'Product added to cart']);
