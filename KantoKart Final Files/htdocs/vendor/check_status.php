<?php
session_start();
require_once '../includes/dbconnect.php';

// Check if vendor is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'vendor') {
    die("Please login as vendor");
}

$vendor_id = $_SESSION['user_id'];

echo "<h2>Product Status Diagnostic</h2>";
echo "<p>Vendor ID: $vendor_id</p>";

// Get all products for this vendor
$query = "SELECT product_id, name, status, date_added FROM products WHERE vendor_id = ? ORDER BY date_added DESC";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $vendor_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
echo "<tr style='background: #f0f0f0;'>
        <th>Product ID</th>
        <th>Name</th>
        <th>Status (Database Value)</th>
        <th>Status Type</th>
        <th>Date Added</th>
        <th>Action</th>
      </tr>";

while ($product = mysqli_fetch_assoc($result)) {
    $status_color = ($product['status'] === 'active') ? 'green' : 'red';
    $status_type = gettype($product['status']);
    
    echo "<tr>";
    echo "<td>{$product['product_id']}</td>";
    echo "<td>{$product['name']}</td>";
    echo "<td style='color: $status_color; font-weight: bold;'>{$product['status']}</td>";
    echo "<td>{$status_type}</td>";
    echo "<td>{$product['date_added']}</td>";
    echo "<td><a href='toggle_status.php?id={$product['product_id']}' style='padding: 5px 10px; background: orange; color: white; text-decoration: none; border-radius: 3px;'>Toggle</a></td>";
    echo "</tr>";
}

echo "</table>";

echo "<hr>";
echo "<h3>Debug Info:</h3>";
echo "<pre>";
echo "Session Role: " . $_SESSION['role'] . "\n";
echo "Session User ID: " . $_SESSION['user_id'] . "\n";
echo "Products Count: " . mysqli_num_rows($result) . "\n";
echo "</pre>";

echo "<p><a href='dashboard.php' style='padding: 10px 20px; background: green; color: white; text-decoration: none; border-radius: 5px;'>Back to Dashboard</a></p>";
?>