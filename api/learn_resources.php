<?php
include_once '../includes/db_connect.php';

$stmt = $pdo->query("SELECT * FROM learning_resources ORDER BY created_at DESC");
$resources = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($resources);
