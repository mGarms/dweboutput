<?php
session_start();
include '../includes/dbconnect.php';
include '../includes/auth_check.php';

check_admin();

$page_title = "Reports & Analytics";
$css_path = "../assets/css/style.css";
$js_path = "../assets/js/script.js";

// Overall statistics
$total_sales_query = "SELECT SUM(total_amount) as total_sales, COUNT(*) as total_orders FROM orders";
$total_sales_result = mysqli_query($conn, $total_sales_query);
$total_sales = mysqli_fetch_assoc($total_sales_result);

// Sales by vendor
$vendor_sales_query = "SELECT u.full_name, u.username, SUM(oi.subtotal) as total_sales, COUNT(DISTINCT oi.order_id) as total_orders
                      FROM order_items oi
                      JOIN users u ON oi.vendor_id = u.user_id
                      GROUP BY oi.vendor_id
                      ORDER BY total_sales DESC";
$vendor_sales_result = mysqli_query($conn, $vendor_sales_query);

// Top selling products
$top_products_query = "SELECT p.name, p.photo, u.full_name as vendor_name,
                      SUM(oi.quantity) as total_sold, SUM(oi.subtotal) as revenue
                      FROM order_items oi
                      JOIN products p ON oi.product_id = p.product_id
                      JOIN users u ON p.vendor_id = u.user_id
                      GROUP BY oi.product_id
                      ORDER BY total_sold DESC
                      LIMIT 10";
$top_products_result = mysqli_query($conn, $top_products_query);

// Sales by category
$category_sales_query = "SELECT c.category_name, SUM(oi.subtotal) as revenue, SUM(oi.quantity) as units_sold
                        FROM order_items oi
                        JOIN products p ON oi.product_id = p.product_id
                        JOIN categories c ON p.category_id = c.category_id
                        GROUP BY p.category_id
                        ORDER BY revenue DESC";
$category_sales_result = mysqli_query($conn, $category_sales_query);

// Orders by status
$status_query = "SELECT status, COUNT(*) as count, SUM(total_amount) as total_amount FROM orders GROUP BY status";
$status_result = mysqli_query($conn, $status_query);
?>
<?php include '../includes/header.php'; ?>

<div class="container py-5">
    <h2 class="mb-4"><i class="bi bi-graph-up"></i> Sales Reports & Analytics</h2>
    
    <!-- Summary Cards -->
    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card dashboard-card card-green">
                <div class="card-body text-center">
                    <i class="bi bi-cash-coin" style="font-size: 3rem;"></i>
                    <h3 class="mt-3">₱<?php echo number_format($total_sales['total_sales'] ?? 0, 2); ?></h3>
                    <p class="mb-0">Total Sales Revenue</p>
                </div>
            </div>
        </div>
        
        <div class="col-lg-6">
            <div class="card dashboard-card card-orange">
                <div class="card-body text-center">
                    <i class="bi bi-receipt" style="font-size: 3rem;"></i>
                    <h3 class="mt-3"><?php echo $total_sales['total_orders'] ?? 0; ?></h3>
                    <p class="mb-0">Total Orders Processed</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Orders by Status -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="bi bi-pie-chart"></i> Orders by Status</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Status</th>
                            <th>Number of Orders</th>
                            <th>Total Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($status = mysqli_fetch_assoc($status_result)): ?>
                        <tr>
                            <td>
                                <span class="badge badge-<?php echo strtolower($status['status']); ?>">
                                    <?php echo $status['status']; ?>
                                </span>
                            </td>
                            <td><?php echo $status['count']; ?></td>
                            <td>₱<?php echo number_format($status['total_amount'], 2); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Vendor Sales Performance -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="bi bi-shop"></i> Vendor Sales Performance</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Vendor</th>
                            <th>Username</th>
                            <th>Total Orders</th>
                            <th>Total Sales</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($vendor = mysqli_fetch_assoc($vendor_sales_result)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($vendor['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($vendor['username']); ?></td>
                            <td><?php echo $vendor['total_orders']; ?></td>
                            <td><strong>₱<?php echo number_format($vendor['total_sales'], 2); ?></strong></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Top Selling Products -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="bi bi-trophy"></i> Top Selling Products</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Rank</th>
                            <th>Product</th>
                            <th>Vendor</th>
                            <th>Units Sold</th>
                            <th>Revenue</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $rank = 1;
                        while ($product = mysqli_fetch_assoc($top_products_result)): 
                        ?>
                        <tr>
                            <td>
                                <span class="badge <?php 
                                    echo $rank === 1 ? 'bg-warning' : ($rank === 2 ? 'bg-secondary' : ($rank === 3 ? 'bg-info' : 'bg-light text-dark')); 
                                ?>">
                                    #<?php echo $rank; ?>
                                </span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="<?php echo htmlspecialchars($product['photo']); ?>" 
                                         width="40" height="40" class="rounded me-2" style="object-fit: cover;">
                                    <?php echo htmlspecialchars($product['name']); ?>
                                </div>
                            </td>
                            <td><?php echo htmlspecialchars($product['vendor_name']); ?></td>
                            <td><?php echo $product['total_sold']; ?> units</td>
                            <td><strong>₱<?php echo number_format($product['revenue'], 2); ?></strong></td>
                        </tr>
                        <?php 
                        $rank++;
                        endwhile; 
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Sales by Category -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="bi bi-tags"></i> Sales by Category</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Category</th>
                            <th>Units Sold</th>
                            <th>Revenue</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($category = mysqli_fetch_assoc($category_sales_result)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($category['category_name']); ?></td>
                            <td><?php echo $category['units_sold']; ?></td>
                            <td><strong>₱<?php echo number_format($category['revenue'], 2); ?></strong></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="text-center mt-4">
        <button onclick="window.print()" class="btn btn-primary">
            <i class="bi bi-printer"></i> Print Report
        </button>
    </div>
</div>

<?php include '../includes/footer.php'; ?>