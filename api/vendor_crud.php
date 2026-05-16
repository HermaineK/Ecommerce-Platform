<?php
session_start();
include_once '../includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'vendor') {
    http_response_code(403);
    exit;
}

$action = $_POST['action'] ?? '';

if ($action === 'delete' && isset($_POST['product_id'])) {
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ? AND vendor_id = ?");
    $stmt->execute([$_POST['product_id'], $_SESSION['user_id']]);
    echo json_encode(['success' => true, 'message' => 'Product deleted']);
} elseif ($action === 'update' && isset($_POST['product_id'])) {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $stmt = $pdo->prepare("UPDATE products SET name = ?, description = ?, price = ? WHERE id = ? AND vendor_id = ?");
    $stmt->execute([$name, $desc, $price, $_POST['product_id'], $_SESSION['user_id']]);
    echo json_encode(['success' => true, 'message' => 'Product updated']);
}
