<?php
session_start();
include '../includes/dbconnect.php';
include '../includes/auth_check.php';

check_admin();

$page_title = "Admin Dashboard";

// Get statistics
$stats = [];

// Total users by role
$users_query = "SELECT role, COUNT(*) as count FROM users GROUP BY role";
$users_result = mysqli_query($conn, $users_query);
while ($row = mysqli_fetch_assoc($users_result)) {
    $stats[$row['role']] = $row['count'];
}

// Total products
$products_query = "SELECT COUNT(*) as total, SUM(CASE WHEN status='active' THEN 1 ELSE 0 END) as active FROM products";
$products_result = mysqli_query($conn, $products_query);
$products_stats = mysqli_fetch_assoc($products_result);

// Total orders and sales
$orders_query = "SELECT COUNT(*) as total_orders, SUM(total_amount) as total_sales FROM orders";
$orders_result = mysqli_query($conn, $orders_query);
$orders_stats = mysqli_fetch_assoc($orders_result);

// Orders by status
$status_query = "SELECT status, COUNT(*) as count FROM orders GROUP BY status";
$status_result = mysqli_query($conn, $status_query);
$order_status = [];
while ($row = mysqli_fetch_assoc($status_result)) {
    $order_status[$row['status']] = $row['count'];
}

// Recent orders
$recent_orders = "SELECT o.*, u.full_name FROM orders o 
                 JOIN users u ON o.customer_id = u.user_id 
                 ORDER BY o.order_date DESC LIMIT 5";
$recent_orders_result = mysqli_query($conn, $recent_orders);

// Top selling products
$top_products = "SELECT p.name, p.photo, SUM(oi.quantity) as total_sold, SUM(oi.subtotal) as revenue
                FROM order_items oi
                JOIN products p ON oi.product_id = p.product_id
                GROUP BY oi.product_id
                ORDER BY total_sold DESC LIMIT 5";
$top_products_result = mysqli_query($conn, $top_products);
?>
<?php include '../includes/header.php'; ?>

<div class="container py-5">
    <h2 class="mb-4"><i class="bi bi-speedometer2"></i> Admin Dashboard</h2>
    
    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <div class="col-lg-3 col-md-6">
            <div class="card dashboard-card card-green">
                <div class="card-body text-center">
                    <i class="bi bi-people" style="font-size: 3rem;"></i>
                    <h3 class="mt-3"><?php echo ($stats['customer'] ?? 0) + ($stats['vendor'] ?? 0) + ($stats['admin'] ?? 0); ?></h3>
                    <p class="mb-0">Total Users</p>
                    <small><?php echo $stats['customer'] ?? 0; ?> Customers | <?php echo $stats['vendor'] ?? 0; ?> Vendors</small>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6">
            <div class="card dashboard-card card-blue">
                <div class="card-body text-center">
                    <i class="bi bi-box-seam" style="font-size: 3rem;"></i>
                    <h3 class="mt-3"><?php echo $products_stats['total']; ?></h3>
                    <p class="mb-0">Total Products</p>
                    <small><?php echo $products_stats['active']; ?> Active</small>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6">
            <div class="card dashboard-card card-orange">
                <div class="card-body text-center">
                    <i class="bi bi-receipt" style="font-size: 3rem;"></i>
                    <h3 class="mt-3"><?php echo $orders_stats['total_orders'] ?? 0; ?></h3>
                    <p class="mb-0">Total Orders</p>
                    <small><?php echo $order_status['Pending'] ?? 0; ?> Pending</small>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6">
            <div class="card dashboard-card card-green">
                <div class="card-body text-center">
                    <i class="bi bi-cash-coin" style="font-size: 3rem;"></i>
                    <h3 class="mt-3">₱<?php echo number_format($orders_stats['total_sales'] ?? 0, 2); ?></h3>
                    <p class="mb-0">Total Sales</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <!-- Recent Orders -->
        <div class="col-lg-7 mb-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-receipt"></i> Recent Orders</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Customer</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($order = mysqli_fetch_assoc($recent_orders_result)): ?>
                                <tr>
                                    <td>#<?php echo $order['order_id']; ?></td>
                                    <td><?php echo htmlspecialchars($order['full_name']); ?></td>
                                    <td>₱<?php echo number_format($order['total_amount'], 2); ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo strtolower($order['status']); ?>">
                                            <?php echo $order['status']; ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($order['order_date'])); ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Top Selling Products -->
        <div class="col-lg-5 mb-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-graph-up"></i> Top Selling Products</h5>
                </div>
                <div class="card-body">
                    <?php while ($product = mysqli_fetch_assoc($top_products_result)): ?>
                    <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                        <img src="<?php echo htmlspecialchars($product['photo']); ?>" 
                             width="50" height="50" class="rounded me-3" style="object-fit: cover;">
                        <div class="flex-grow-1">
                            <strong><?php echo htmlspecialchars($product['name']); ?></strong><br>
                            <small class="text-muted">
                                Sold: <?php echo $product['total_sold']; ?> units | 
                                Revenue: ₱<?php echo number_format($product['revenue'], 2); ?>
                            </small>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="row g-4">
        <div class="col-md-3">
            <a href="vendor_approvals.php" class="text-decoration-none">
                <div class="card dashboard-card card-orange text-center">
                    <div class="card-body">
                        <i class="bi bi-shop" style="font-size: 3rem;"></i>
                        <h5 class="mt-3">Vendor Approvals</h5>
                        <p class="mb-0">Review pending vendors</p>
                    </div>
                </div>
            </a>
        </div>
        
        <div class="col-md-3">
            <a href="manage_users.php" class="text-decoration-none">
                <div class="card dashboard-card card-green text-center">
                    <div class="card-body">
                        <i class="bi bi-people-fill" style="font-size: 3rem;"></i>
                        <h5 class="mt-3">Manage Users</h5>
                        <p class="mb-0">View and manage all users</p>
                    </div>
                </div>
            </a>
        </div>
        
        <div class="col-md-3">
            <a href="reports.php" class="text-decoration-none">
                <div class="card dashboard-card card-blue text-center">
                    <div class="card-body">
                        <i class="bi bi-graph-up-arrow" style="font-size: 3rem;"></i>
                        <h5 class="mt-3">View Reports</h5>
                        <p class="mb-0">Sales and analytics reports</p>
                    </div>
                </div>
            </a>
        </div>
        
        <div class="col-md-3">
            <a href="../catalog.php" class="text-decoration-none">
                <div class="card dashboard-card card-green text-center">
                    <div class="card-body">
                        <i class="bi bi-grid-fill" style="font-size: 3rem;"></i>
                        <h5 class="mt-3">View Catalog</h5>
                        <p class="mb-0">Browse all products</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
    
    <!-- Additional Admin Tools -->
    <div class="row g-4 mt-2">
        <div class="col-md-3">
            <a href="manage_categories.php" class="text-decoration-none">
                <div class="card dashboard-card card-orange text-center">
                    <div class="card-body">
                        <i class="bi bi-tag-fill" style="font-size: 3rem;"></i>
                        <h5 class="mt-3">Manage Categories</h5>
                        <p class="mb-0">Edit category images</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
