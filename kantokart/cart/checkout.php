<?php
session_start();
include '../includes/dbconnect.php';
include '../includes/auth_check.php';

check_customer();

$page_title = "Checkout";
$css_path = "../assets/css/style.css";
$js_path = "../assets/js/script.js";

$user_id = $_SESSION['user_id'];

// Get cart items
$cart_query = "SELECT c.*, p.name, p.price, p.stock, p.vendor_id
               FROM cart c
               JOIN products p ON c.product_id = p.product_id
               WHERE c.user_id = ?";
$stmt = mysqli_prepare($conn, $cart_query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$cart_result = mysqli_stmt_get_result($stmt);

$cart_items = [];
$total_amount = 0;

while ($item = mysqli_fetch_assoc($cart_result)) {
    $subtotal = $item['price'] * $item['quantity'];
    $item['subtotal'] = $subtotal;
    $total_amount += $subtotal;
    $cart_items[] = $item;
}

if (empty($cart_items)) {
    header("Location: view_cart.php");
    exit();
}

// Get user info
$user_query = "SELECT * FROM users WHERE user_id = ?";
$stmt = mysqli_prepare($conn, $user_query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// Handle checkout
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $delivery_address = mysqli_real_escape_string($conn, trim($_POST['delivery_address']));
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
    $notes = mysqli_real_escape_string($conn, trim($_POST['notes']));
    
    $delivery_fee = 50.00;
    $order_total = $total_amount + $delivery_fee;
    
    // Start transaction
    mysqli_begin_transaction($conn);
    
    try {
        // Create order
        $order_query = "INSERT INTO orders (customer_id, total_amount, status, payment_method, delivery_address, notes) 
                       VALUES (?, ?, 'Pending', ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $order_query);
        mysqli_stmt_bind_param($stmt, "idsss", $user_id, $order_total, $payment_method, $delivery_address, $notes);
        mysqli_stmt_execute($stmt);
        
        $order_id = mysqli_insert_id($conn);
        
        // Insert order items and update stock
        foreach ($cart_items as $item) {
            // Check stock availability
            $stock_check = "SELECT stock FROM products WHERE product_id = ? FOR UPDATE";
            $stmt = mysqli_prepare($conn, $stock_check);
            mysqli_stmt_bind_param($stmt, "i", $item['product_id']);
            mysqli_stmt_execute($stmt);
            $stock_result = mysqli_stmt_get_result($stmt);
            $stock_data = mysqli_fetch_assoc($stock_result);
            
            if ($stock_data['stock'] < $item['quantity']) {
                throw new Exception("Insufficient stock for " . $item['name']);
            }
            
            // Insert order item
            $item_query = "INSERT INTO order_items (order_id, product_id, vendor_id, quantity, price, subtotal) 
                          VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($conn, $item_query);
            mysqli_stmt_bind_param($stmt, "iiidd", 
                $order_id, $item['product_id'], $item['vendor_id'], 
                $item['quantity'], $item['price'], $item['subtotal']
            );
            mysqli_stmt_execute($stmt);
            
            // Update stock
            $update_stock = "UPDATE products SET stock = stock - ? WHERE product_id = ?";
            $stmt = mysqli_prepare($conn, $update_stock);
            mysqli_stmt_bind_param($stmt, "ii", $item['quantity'], $item['product_id']);
            mysqli_stmt_execute($stmt);
        }
        
        // Clear cart
        $clear_cart = "DELETE FROM cart WHERE user_id = ?";
        $stmt = mysqli_prepare($conn, $clear_cart);
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);
        
        // Commit transaction
        mysqli_commit($conn);
        
        header("Location: ../customer/orders.php?success=Order placed successfully! Order ID: #" . $order_id);
        exit();
        
    } catch (Exception $e) {
        mysqli_rollback($conn);
        $error = $e->getMessage();
    }
}
?>
<?php include '../includes/header.php'; ?>

<div class="container py-5">
    <h2 class="mb-4"><i class="bi bi-credit-card"></i> Checkout</h2>
    
    <?php if (isset($error)): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?php echo $error; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <form method="POST" action="">
        <div class="row">
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-geo-alt"></i> Delivery Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="delivery_address" class="form-label">Delivery Address *</label>
                            <textarea class="form-control" id="delivery_address" name="delivery_address" 
                                      rows="3" required><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label for="payment_method" class="form-label">Payment Method *</label>
                            <select class="form-select" id="payment_method" name="payment_method" required>
                                <option value="">Choose payment method...</option>
                                <option value="Cash on Delivery">Cash on Delivery</option>
                                <option value="GCash">GCash</option>
                                <option value="Bank Transfer">Bank Transfer</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="notes" class="form-label">Order Notes (Optional)</label>
                            <textarea class="form-control" id="notes" name="notes" rows="2" 
                                      placeholder="Any special instructions for your order?"></textarea>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-box-seam"></i> Order Items</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Price</th>
                                        <th>Quantity</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($cart_items as $item): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                                        <td>₱<?php echo number_format($item['price'], 2); ?></td>
                                        <td><?php echo $item['quantity']; ?></td>
                                        <td>₱<?php echo number_format($item['subtotal'], 2); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card cart-summary">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Order Summary</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal</span>
                            <strong>₱<?php echo number_format($total_amount, 2); ?></strong>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span>Delivery Fee</span>
                            <strong>₱50.00</strong>
                        </div>
                        
                        <hr>
                        
                        <div class="d-flex justify-content-between mb-4">
                            <h5>Total</h5>
                            <h5 class="text-success">₱<?php echo number_format($total_amount + 50, 2); ?></h5>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100 btn-lg">
                            <i class="bi bi-check-circle"></i> Place Order
                        </button>
                        
                        <a href="view_cart.php" class="btn btn-outline-secondary w-100 mt-2">
                            <i class="bi bi-arrow-left"></i> Back to Cart
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>