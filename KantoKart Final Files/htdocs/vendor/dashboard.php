<?php
session_start();
include '../includes/dbconnect.php';
include '../includes/auth_check.php';

check_vendor();

$page_title = "Vendor Dashboard";

$vendor_id = $_SESSION['user_id'];

// Get statistics
$stats_query = "SELECT 
    COUNT(*) as total_products,
    SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) as active_products,
    SUM(stock) as total_stock
    FROM products WHERE vendor_id = ?";
$stmt = mysqli_prepare($conn, $stats_query);
mysqli_stmt_bind_param($stmt, "i", $vendor_id);
mysqli_stmt_execute($stmt);
$stats = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// Get order statistics
$orders_query = "SELECT 
    COUNT(DISTINCT o.order_id) as total_orders,
    SUM(oi.subtotal) as total_sales,
    COUNT(CASE WHEN o.status = 'Pending' THEN 1 END) as pending_orders
    FROM order_items oi
    JOIN orders o ON oi.order_id = o.order_id
    WHERE oi.vendor_id = ?";
$stmt = mysqli_prepare($conn, $orders_query);
mysqli_stmt_bind_param($stmt, "i", $vendor_id);
mysqli_stmt_execute($stmt);
$order_stats = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// Get recent products
$recent_products = "SELECT * FROM products WHERE vendor_id = ? ORDER BY date_added DESC LIMIT 5";
$stmt = mysqli_prepare($conn, $recent_products);
mysqli_stmt_bind_param($stmt, "i", $vendor_id);
mysqli_stmt_execute($stmt);
$products_result = mysqli_stmt_get_result($stmt);

// Get recent orders
$recent_orders = "SELECT DISTINCT o.*, 
    (SELECT SUM(oi2.subtotal) FROM order_items oi2 WHERE oi2.order_id = o.order_id AND oi2.vendor_id = ?) as vendor_amount
    FROM orders o
    JOIN order_items oi ON o.order_id = oi.order_id
    WHERE oi.vendor_id = ?
    ORDER BY o.order_date DESC LIMIT 5";
$stmt = mysqli_prepare($conn, $recent_orders);
mysqli_stmt_bind_param($stmt, "ii", $vendor_id, $vendor_id);
mysqli_stmt_execute($stmt);
$orders_result = mysqli_stmt_get_result($stmt);
?>
<?php include '../includes/header.php'; ?>

<div class="container py-5">
    <h2 class="mb-4"><i class="bi bi-speedometer2"></i> Vendor Dashboard</h2>
    
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php echo htmlspecialchars($_GET['success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <div class="col-lg-3 col-md-6">
            <div class="card dashboard-card card-green">
                <div class="card-body text-center">
                    <i class="bi bi-box-seam" style="font-size: 3rem;"></i>
                    <h3 class="mt-3"><?php echo $stats['total_products']; ?></h3>
                    <p class="mb-0">Total Products</p>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6">
            <div class="card dashboard-card card-blue">
                <div class="card-body text-center">
                    <i class="bi bi-check-circle" style="font-size: 3rem;"></i>
                    <h3 class="mt-3"><?php echo $stats['active_products']; ?></h3>
                    <p class="mb-0">Active Products</p>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6">
            <div class="card dashboard-card card-orange">
                <div class="card-body text-center">
                    <i class="bi bi-cart-check" style="font-size: 3rem;"></i>
                    <h3 class="mt-3"><?php echo $order_stats['total_orders'] ?? 0; ?></h3>
                    <p class="mb-0">Total Orders</p>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6">
            <div class="card dashboard-card card-green">
                <div class="card-body text-center">
                    <i class="bi bi-cash-coin" style="font-size: 3rem;"></i>
                    <h3 class="mt-3">₱<?php echo number_format($order_stats['total_sales'] ?? 0, 2); ?></h3>
                    <p class="mb-0">Total Sales</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <!-- Recent Products -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-box"></i> Recent Products</h5>
                    <a href="/vendor/add_product.php" class="btn btn-sm btn-light">
                        <i class="bi bi-plus-circle"></i> Add New
                    </a>
                </div>
                <div class="card-body">
                    <?php if (mysqli_num_rows($products_result) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Price</th>
                                        <th>Stock</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($product = mysqli_fetch_assoc($products_result)): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($product['name']); ?></td>
                                        <td>₱<?php echo number_format($product['price'], 2); ?></td>
                                        <td><?php echo $product['stock']; ?></td>
                                        <td>
                                            <span class="badge <?php echo $product['status'] === 'active' ? 'bg-success' : 'bg-secondary'; ?>">
                                                <?php echo $product['status']; ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                        <a href="dashboard.php" class="btn btn-sm btn-outline-primary">View All Products</a>
                    <?php else: ?>
                        <p class="text-muted text-center py-3">No products yet. <a href="/vendor/add_product.php">Add your first product</a></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Recent Orders -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-receipt"></i> Recent Orders</h5>
                    <a href="view_orders.php" class="btn btn-sm btn-light">View All</a>
                </div>
                <div class="card-body">
                    <?php if (mysqli_num_rows($orders_result) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Order #</th>
                                        <th>Date</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($order = mysqli_fetch_assoc($orders_result)): ?>
                                    <tr>
                                        <td>#<?php echo $order['order_id']; ?></td>
                                        <td><?php echo date('M d', strtotime($order['order_date'])); ?></td>
                                        <td>₱<?php echo number_format($order['vendor_amount'], 2); ?></td>
                                        <td>
                                            <span class="badge badge-<?php echo strtolower($order['status']); ?>">
                                                <?php echo $order['status']; ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted text-center py-3">No orders yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- All Products List -->
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="bi bi-list-ul"></i> All My Products</h5>
        </div>
        <div class="card-body">
            <?php
            $all_products = "SELECT p.*, c.category_name FROM products p 
                            LEFT JOIN categories c ON p.category_id = c.category_id 
                            WHERE p.vendor_id = ? ORDER BY p.date_added DESC";
            $stmt = mysqli_prepare($conn, $all_products);
            mysqli_stmt_bind_param($stmt, "i", $vendor_id);
            mysqli_stmt_execute($stmt);
            $all_products_result = mysqli_stmt_get_result($stmt);
            ?>
            
            <?php if (mysqli_num_rows($all_products_result) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($product = mysqli_fetch_assoc($all_products_result)): ?>
                            <tr>
                                <td>
                                    <img src="<?php echo htmlspecialchars($product['photo']); ?>" 
                                         width="50" height="50" class="rounded" style="object-fit: cover;">
                                </td>
                                <td><?php echo htmlspecialchars($product['name']); ?></td>
                                <td><?php echo htmlspecialchars($product['category_name'] ?? 'N/A'); ?></td>
                                <td>₱<?php echo number_format($product['price'], 2); ?></td>
                                <td>
                                    <span class="badge <?php echo $product['stock'] > 10 ? 'bg-success' : ($product['stock'] > 0 ? 'bg-warning' : 'bg-danger'); ?>">
                                        <?php echo $product['stock']; ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($product['status'] === 'active'): ?>
                                        <span class="badge bg-success">
                                            <i class="bi bi-check-circle-fill"></i> Active
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">
                                            <i class="bi bi-x-circle-fill"></i> Inactive
                                        </span>
                                    <?php endif; ?>
                                    <br>
                                    <small class="text-muted" style="font-size: 0.7rem;">
                                        (<?php echo htmlspecialchars($product['status']); ?>)
                                    </small>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="edit_product.php?id=<?php echo $product['product_id']; ?>" 
                                           class="btn btn-sm btn-warning" 
                                           title="Edit Product">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="toggle_status.php?id=<?php echo $product['product_id']; ?>" 
                                           class="btn btn-sm <?php echo $product['status'] === 'active' ? 'btn-success' : 'btn-secondary'; ?>"
                                           title="<?php echo $product['status'] === 'active' ? 'Deactivate' : 'Activate'; ?> Product"
                                           onclick="return confirm('Are you sure you want to <?php echo $product['status'] === 'active' ? 'deactivate' : 'activate'; ?> this product?')">
                                            <i class="bi bi-<?php echo $product['status'] === 'active' ? 'toggle-on' : 'toggle-off'; ?>"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-center text-muted py-4">
                    No products yet. <a href="/vendor/add_product.php" class="btn btn-primary">Add Your First Product</a>
                </p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>