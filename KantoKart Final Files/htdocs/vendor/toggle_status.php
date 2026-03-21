<?php
session_start();
require_once '../includes/dbconnect.php';

// Check if vendor is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'vendor') {
    header("Location: login.php");
    exit();
}

$vendor_id = $_SESSION['user_id'];

// Get product ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: /vendor/dashboard.php?error=Invalid product ID");
    exit();
}

$product_id = (int)$_GET['id'];

// Verify this product belongs to this vendor
$verify_query = "SELECT status FROM products WHERE product_id = ? AND vendor_id = ?";
$stmt = mysqli_prepare($conn, $verify_query);
mysqli_stmt_bind_param($stmt, "ii", $product_id, $vendor_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 0) {
    header("Location: /vendor/dashboard.php?error=Product not found or access denied");
    exit();
}

$product = mysqli_fetch_assoc($result);
$current_status = $product['status'];

// Toggle status
$new_status = ($current_status === 'active') ? 'inactive' : 'active';

// Update status
$update_query = "UPDATE products SET status = ? WHERE product_id = ? AND vendor_id = ?";
$stmt = mysqli_prepare($conn, $update_query);
mysqli_stmt_bind_param($stmt, "sii", $new_status, $product_id, $vendor_id);

if (mysqli_stmt_execute($stmt)) {
    $message = "Product status updated to: " . strtoupper($new_status);
    header("Location: /vendor/dashboard.php?success=" . urlencode($message));
} else {
    header("Location: /vendor/dashboard.php?error=Failed to update status");
}
exit();
?>