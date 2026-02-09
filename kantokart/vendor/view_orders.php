<?php
session_start();
include '../includes/dbconnect.php';
include '../includes/auth_check.php';

check_vendor();

$page_title = "Vendor Orders";
$css_path = "../assets/css/style.css";
$js_path = "../assets/js/script.js";

$vendor_id = $_SESSION['user_id'];

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $order_id = (int)$_POST['order_id'];
    $new_status = mysqli_real_escape_string($conn, $_POST['status']);
    
    $update_query = "UPDATE orders SET status = ? WHERE order_id = ?";
    $stmt = mysqli_prepare($conn, $update_query);
    mysqli_stmt_bind_param($stmt, "si", $new_status, $order_id);
    
    if (mysqli_stmt_execute($stmt)) {
        header("Location: view_orders.php?success=Order status updated");
        exit();
    }
}

// Get orders containing vendor's products
$orders_query = "SELECT DISTINCT o.*, u.full_name as customer_name, u.phone, u.email,
    (SELECT SUM(oi2.subtotal) FROM order_items oi2 WHERE oi2.order_id = o.order_id AND oi2.vendor_id = ?) as vendor_amount
    FROM orders o
    JOIN users u ON o.customer_id = u.user_id
    JOIN order_items oi ON o.order_id = oi.order_id
    WHERE oi.vendor_id = ?
    ORDER BY o.order_date DESC";
$stmt = mysqli_prepare($conn, $orders_query);
mysqli_stmt_bind_param($stmt, "ii", $vendor_id, $vendor_id);
mysqli_stmt_execute($stmt);
$orders_result = mysqli_stmt_get_result($stmt);
?>
<?php include '../includes/header.php'; ?>

<div class="container py-5">
    <h2 class="mb-4"><i class="bi bi-box-seam"></i> My Orders</h2>
    
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php echo htmlspecialchars($_GET['success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <?php if (mysqli_num_rows($orders_result) > 0): ?>
        <?php while ($order = mysqli_fetch_assoc($orders_result)): ?>
            <div class="card mb-4">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col-md-2">
                            <strong>Order #<?php echo $order['order_id']; ?></strong>
                        </div>
                        <div class="col-md-3">
                            <i class="bi bi-calendar"></i> <?php echo date('M d, Y g:i A', strtotime($order['order_date'])); ?>
                        </div>
                        <div class="col-md-3">
                            <i class="bi bi-person"></i> <?php echo htmlspecialchars($order['customer_name']); ?>
                        </div>
                        <div class="col-md-2">
                            <strong>₱<?php echo number_format($order['vendor_amount'], 2); ?></strong>
                        </div>
                        <div class="col-md-2 text-end">
                            <span class="badge badge-<?php echo strtolower($order['status']); ?>">
                                <?php echo $order['status']; ?>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <?php
                    // Get vendor's items in this order
                    $items_query = "SELECT oi.*, p.name, p.photo 
                                   FROM order_items oi 
                                   JOIN products p ON oi.product_id = p.product_id 
                                   WHERE oi.order_id = ? AND oi.vendor_id = ?";
                    $stmt = mysqli_prepare($conn, $items_query);
                    mysqli_stmt_bind_param($stmt, "ii", $order['order_id'], $vendor_id);
                    mysqli_stmt_execute($stmt);
                    $items_result = mysqli_stmt_get_result($stmt);
                    ?>
                    
                    <h6 class="mb-3">Order Items:</h6>
                    <div class="row mb-3">
                        <?php while ($item = mysqli_fetch_assoc($items_result)): ?>
                        <div class="col-md-6 mb-2">
                            <div class="d-flex align-items-center">
                                <img src="<?php echo htmlspecialchars($item['photo']); ?>" 
                                     width="60" height="60" class="rounded me-3" 
                                     style="object-fit: cover;">
                                <div>
                                    <strong><?php echo htmlspecialchars($item['name']); ?></strong><br>
                                    <small class="text-muted">
                                        Qty: <?php echo $item['quantity']; ?> × ₱<?php echo number_format($item['price'], 2); ?> = 
                                        ₱<?php echo number_format($item['subtotal'], 2); ?>
                                    </small>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Customer Info:</h6>
                            <p class="mb-1"><i class="bi bi-person"></i> <?php echo htmlspecialchars($order['customer_name']); ?></p>
                            <?php if (!empty($order['phone'])): ?>
                            <p class="mb-1"><i class="bi bi-telephone"></i> <?php echo htmlspecialchars($order['phone']); ?></p>
                            <?php endif; ?>
                            <?php if (!empty($order['email'])): ?>
                            <p class="mb-1"><i class="bi bi-envelope"></i> <?php echo htmlspecialchars($order['email']); ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <h6>Delivery Info:</h6>
                            <p class="mb-1">
                                <strong>Address:</strong><br>
                                <?php echo nl2br(htmlspecialchars($order['delivery_address'])); ?>
                            </p>
                            <p class="mb-1">
                                <strong>Payment:</strong> <?php echo htmlspecialchars($order['payment_method']); ?>
                            </p>
                            <?php if (!empty($order['notes'])): ?>
                            <p class="mb-1">
                                <strong>Notes:</strong> <?php echo nl2br(htmlspecialchars($order['notes'])); ?>
                            </p>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <form method="POST" action="" class="row align-items-end">
                        <input type="hidden" name="order_id" value="<?php echo $order['order_id']; ?>">
                        <div class="col-md-6">
                            <label class="form-label">Update Order Status:</label>
                            <select class="form-select" name="status" required>
                                <option value="Pending" <?php echo $order['status'] === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="Preparing" <?php echo $order['status'] === 'Preparing' ? 'selected' : ''; ?>>Preparing</option>
                                <option value="Delivered" <?php echo $order['status'] === 'Delivered' ? 'selected' : ''; ?>>Delivered</option>
                                <option value="Cancelled" <?php echo $order['status'] === 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button type="submit" name="update_status" class="btn btn-primary w-100">
                                <i class="bi bi-check-circle"></i> Update Status
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="text-center py-5">
            <i class="bi bi-inbox" style="font-size: 5rem; color: #CCC;"></i>
            <h4 class="mt-3 text-muted">No orders yet</h4>
            <p class="text-muted">Orders containing your products will appear here</p>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>