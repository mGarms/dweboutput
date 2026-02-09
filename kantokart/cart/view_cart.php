<?php
session_start();
include '../includes/dbconnect.php';
include '../includes/auth_check.php';

check_customer();

$page_title = "Shopping Cart";
$css_path = "../assets/css/style.css";
$js_path = "../assets/js/script.js";

$user_id = $_SESSION['user_id'];

// Handle cart updates
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'update') {
            $cart_id = (int)$_POST['cart_id'];
            $quantity = (int)$_POST['quantity'];
            
            if ($quantity > 0) {
                $update_query = "UPDATE cart SET quantity = ? WHERE cart_id = ? AND user_id = ?";
                $stmt = mysqli_prepare($conn, $update_query);
                mysqli_stmt_bind_param($stmt, "iii", $quantity, $cart_id, $user_id);
                mysqli_stmt_execute($stmt);
            }
        } elseif ($_POST['action'] === 'remove') {
            $cart_id = (int)$_POST['cart_id'];
            $delete_query = "DELETE FROM cart WHERE cart_id = ? AND user_id = ?";
            $stmt = mysqli_prepare($conn, $delete_query);
            mysqli_stmt_bind_param($stmt, "ii", $cart_id, $user_id);
            mysqli_stmt_execute($stmt);
        }
        header("Location: view_cart.php");
        exit();
    }
}

// Get cart items
$cart_query = "SELECT c.*, p.name, p.price, p.stock, p.photo, u.full_name as vendor_name
               FROM cart c
               JOIN products p ON c.product_id = p.product_id
               JOIN users u ON p.vendor_id = u.user_id
               WHERE c.user_id = ?
               ORDER BY c.added_at DESC";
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
?>
<?php include '../includes/header.php'; ?>

<div class="container py-5">
    <h2 class="mb-4"><i class="bi bi-cart3"></i> Shopping Cart</h2>
    
    <?php if (empty($cart_items)): ?>
        <div class="text-center py-5">
            <i class="bi bi-cart-x" style="font-size: 5rem; color: #CCC;"></i>
            <h4 class="mt-3 text-muted">Your cart is empty</h4>
            <p class="text-muted">Add some products to get started!</p>
            <a href="../catalog.php" class="btn btn-primary mt-3">
                <i class="bi bi-shop"></i> Continue Shopping
            </a>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-lg-8">
                <?php foreach ($cart_items as $item): ?>
                <div class="cart-item">
                    <div class="row align-items-center">
                        <div class="col-md-2">
                            <img src="<?php echo htmlspecialchars($item['photo']); ?>" 
                                 class="img-fluid rounded" 
                                 alt="<?php echo htmlspecialchars($item['name']); ?>">
                        </div>
                        <div class="col-md-4">
                            <h5 class="mb-1"><?php echo htmlspecialchars($item['name']); ?></h5>
                            <p class="text-muted small mb-0">
                                <i class="bi bi-shop"></i> <?php echo htmlspecialchars($item['vendor_name']); ?>
                            </p>
                            <p class="text-muted small">
                                Stock: <?php echo $item['stock']; ?> available
                            </p>
                        </div>
                        <div class="col-md-2">
                            <p class="mb-0 fw-bold">₱<?php echo number_format($item['price'], 2); ?></p>
                        </div>
                        <div class="col-md-2">
                            <form method="POST" action="" class="d-inline">
                                <input type="hidden" name="action" value="update">
                                <input type="hidden" name="cart_id" value="<?php echo $item['cart_id']; ?>">
                                <div class="input-group input-group-sm">
                                    <input type="number" class="form-control" name="quantity" 
                                           value="<?php echo $item['quantity']; ?>" 
                                           min="1" max="<?php echo $item['stock']; ?>"
                                           onchange="this.form.submit()">
                                </div>
                            </form>
                        </div>
                        <div class="col-md-2">
                            <div class="d-flex justify-content-between align-items-center">
                                <strong class="text-success">₱<?php echo number_format($item['subtotal'], 2); ?></strong>
                                <form method="POST" action="" class="d-inline ms-2">
                                    <input type="hidden" name="action" value="remove">
                                    <input type="hidden" name="cart_id" value="<?php echo $item['cart_id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-danger" 
                                            onclick="return confirm('Remove this item from cart?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <div class="mt-3">
                    <a href="../catalog.php" class="btn btn-outline-primary">
                        <i class="bi bi-arrow-left"></i> Continue Shopping
                    </a>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="cart-summary">
                    <h4 class="mb-4">Order Summary</h4>
                    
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
                    
                    <a href="checkout.php" class="btn btn-primary w-100 btn-lg">
                        <i class="bi bi-credit-card"></i> Proceed to Checkout
                    </a>
                    
                    <p class="text-muted small mt-3 text-center">
                        <i class="bi bi-shield-check"></i> Secure checkout guaranteed
                    </p>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>