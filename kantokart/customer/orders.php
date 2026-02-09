<?php
session_start();
include '../includes/dbconnect.php';
include '../includes/auth_check.php';

check_customer();

$page_title = "My Orders";

$user_id = $_SESSION['user_id'];

// Get customer orders
$orders_query = "SELECT * FROM orders WHERE customer_id = ? ORDER BY order_date DESC";
$stmt = mysqli_prepare($conn, $orders_query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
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
            <div class="card mb-3">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col-md-3">
                            <strong>Order #<?php echo $order['order_id']; ?></strong><br>
                            <small class="text-muted"><?php echo date('M d, Y g:i A', strtotime($order['order_date'])); ?></small>
                        </div>
                        <div class="col-md-3">
                            <strong>Total:</strong> ₱<?php echo number_format($order['total_amount'], 2); ?>
                        </div>
                        <div class="col-md-3">
                            <strong>Payment:</strong> <?php echo htmlspecialchars($order['payment_method']); ?>
                        </div>
                        <div class="col-md-3 text-end">
                            <span class="badge badge-<?php echo strtolower($order['status']); ?>">
                                <?php echo $order['status']; ?>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <?php
                    // Get order items
                    $items_query = "SELECT oi.*, p.name, p.photo 
                                   FROM order_items oi 
                                   JOIN products p ON oi.product_id = p.product_id 
                                   WHERE oi.order_id = ?";
                    $stmt = mysqli_prepare($conn, $items_query);
                    mysqli_stmt_bind_param($stmt, "i", $order['order_id']);
                    mysqli_stmt_execute($stmt);
                    $items_result = mysqli_stmt_get_result($stmt);
                    ?>
                    
                    <div class="row">
                        <?php while ($item = mysqli_fetch_assoc($items_result)): ?>
                        <div class="col-md-6 mb-2">
                            <div class="d-flex align-items-center">
                                <img src="<?php echo htmlspecialchars($item['photo']); ?>" 
                                     width="60" height="60" class="rounded me-3" 
                                     style="object-fit: cover;">
                                <div>
                                    <strong><?php echo htmlspecialchars($item['name']); ?></strong><br>
                                    <small class="text-muted">
                                        <?php echo $item['quantity']; ?> x ₱<?php echo number_format($item['price'], 2); ?> = 
                                        ₱<?php echo number_format($item['subtotal'], 2); ?>
                                    </small>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                    
                    <?php if (!empty($order['delivery_address'])): ?>
                    <hr>
                    <div class="row">
                        <div class="col-md-6">
                            <strong>Delivery Address:</strong><br>
                            <?php echo nl2br(htmlspecialchars($order['delivery_address'])); ?>
                        </div>
                        <?php if (!empty($order['notes'])): ?>
                        <div class="col-md-6">
                            <strong>Notes:</strong><br>
                            <?php echo nl2br(htmlspecialchars($order['notes'])); ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="text-center py-5">
            <i class="bi bi-inbox" style="font-size: 5rem; color: #CCC;"></i>
            <h4 class="mt-3 text-muted">No orders yet</h4>
            <p class="text-muted">Start shopping to place your first order!</p>
            <a href="../catalog.php" class="btn btn-primary mt-3">
                <i class="bi bi-shop"></i> Browse Products
            </a>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>