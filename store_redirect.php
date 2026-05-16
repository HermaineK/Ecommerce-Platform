<?php
session_start();
include_once 'includes/session_check.php';
include_once 'includes/db_connect.php';

$user_id = $_SESSION['user_id'] ?? 1;

try {
    $stmt = $pdo->prepare("SELECT * FROM stores WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $store = $stmt->fetch();
    if ($store) {
        header("Location: store_manage.php");
    } else {
        header("Location: create_store.php");
    }
    exit();
} catch (Exception $e) {
    // fallback: redirect to create store
    header("Location: create_store.php");
    exit();
}
