<?php
session_start();
include_once '../includes/db_connect.php';

if (!isset($_SESSION['user_id'])) exit;

$user_id = $_SESSION['user_id'];

if (isset($_POST['product_id'])) {
    $product_id = $_POST['product_id'];

    // Check if already in wishlist
    $stmt = $pdo->prepare("SELECT * FROM wishlist WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$user_id, $product_id]);
    $exists = $stmt->fetch();

    if ($exists) {
        // Remove
        $stmt = $pdo->prepare("DELETE FROM wishlist WHERE id = ?");
        $stmt->execute([$exists['id']]);
        echo json_encode(['success' => true, 'message' => 'Removed from wishlist']);
    } else {
        // Add
        $stmt = $pdo->prepare("INSERT INTO wishlist (user_id, product_id) VALUES (?, ?)");
        $stmt->execute([$user_id, $product_id]);
        echo json_encode(['success' => true, 'message' => 'Added to wishlist']);
    }
} elseif (isset($_POST['remove']) && isset($_POST['wishlist_id'])) {
    $stmt = $pdo->prepare("DELETE FROM wishlist WHERE id = ?");
    $stmt->execute([$_POST['wishlist_id']]);
    echo json_encode(['success' => true, 'message' => 'Removed from wishlist']);
}
