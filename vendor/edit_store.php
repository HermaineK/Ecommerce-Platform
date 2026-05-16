<?php
include '../includes/db_connect.php';
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: ../auth/login.php"); exit; }
$user_id = $_SESSION['user_id'];

// fetch vendor
$stmt = $conn->prepare("SELECT * FROM vendors WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();
$vendor = $res->fetch_assoc();
if (!$vendor) { header("Location: create_store.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $store_name = trim($_POST['store_name']);
    $description = trim($_POST['description']);
    $logoFile = $vendor['logo'];
    $bannerFile = $vendor['banner'];

    if (!empty($_FILES['logo']['name'])) {
        $logoFile = time() . "_logo_" . preg_replace('/\s+/', '_', basename($_FILES['logo']['name']));
        move_uploaded_file($_FILES['logo']['tmp_name'], "../uploads/stores/" . $logoFile);
        if ($vendor['logo'] && file_exists("../uploads/stores/".$vendor['logo']) && $vendor['logo'] !== 'default_store.png') @unlink("../uploads/stores/".$vendor['logo']);
    }
    if (!empty($_FILES['banner']['name'])) {
        $bannerFile = time() . "_banner_" . preg_replace('/\s+/', '_', basename($_FILES['banner']['name']));
        move_uploaded_file($_FILES['banner']['tmp_name'], "../uploads/stores/" . $bannerFile);
        if ($vendor['banner'] && file_exists("../uploads/stores/".$vendor['banner']) && $vendor['banner'] !== 'default_banner.jpg') @unlink("../uploads/stores/".$vendor['banner']);
    }

    $stmt = $conn->prepare("UPDATE vendors SET store_name = ?, description = ?, logo = ?, banner = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $store_name, $description, $logoFile, $bannerFile, $vendor['id']);
    if ($stmt->execute()) {
        header("Location: vendor_dashboard.php");
        exit;
    } else {
        $error = $stmt->error;
    }
}
?>

<?php include '../includes/header.php'; ?>
<link rel="stylesheet" href="../assets/css/create_store.css">
<script defer src="../assets/js/edit_store.js"></script>
<?php include '../html/edit_store.html'; ?>
<?php include '../includes/footer.php'; ?>
