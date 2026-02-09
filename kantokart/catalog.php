<?php
session_start();
include 'includes/dbconnect.php';

$page_title = "Product Catalog";

// Handle Add to Cart
if (isset($_GET['action']) && $_GET['action'] === 'add_to_cart' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
        header("Location: /kantokart/login.php?error=Please login as customer to add items to cart");
        exit();
    }
    
    $product_id = (int)$_POST['product_id'];
    $quantity = (int)$_POST['quantity'];
    $user_id = $_SESSION['user_id'];
    
    // Check product availability
    $check_query = "SELECT stock FROM products WHERE product_id = ? AND status = 'active'";
    $stmt = mysqli_prepare($conn, $check_query);
    mysqli_stmt_bind_param($stmt, "i", $product_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $product = mysqli_fetch_assoc($result);
    
    if ($product && $product['stock'] >= $quantity) {
        // Check if item already in cart
        $cart_check = "SELECT * FROM cart WHERE user_id = ? AND product_id = ?";
        $stmt = mysqli_prepare($conn, $cart_check);
        mysqli_stmt_bind_param($stmt, "ii", $user_id, $product_id);
        mysqli_stmt_execute($stmt);
        $cart_result = mysqli_stmt_get_result($stmt);
        
        if (mysqli_num_rows($cart_result) > 0) {
            // Update quantity
            $update_query = "UPDATE cart SET quantity = quantity + ? WHERE user_id = ? AND product_id = ?";
            $stmt = mysqli_prepare($conn, $update_query);
            mysqli_stmt_bind_param($stmt, "iii", $quantity, $user_id, $product_id);
            mysqli_stmt_execute($stmt);
        } else {
            // Add new item
            $insert_query = "INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)";
            $stmt = mysqli_prepare($conn, $insert_query);
            mysqli_stmt_bind_param($stmt, "iii", $user_id, $product_id, $quantity);
            mysqli_stmt_execute($stmt);
        }
        
        header("Location: /kantokart/catalog.php?success=Item added to cart");
        exit();
    } else {
        header("Location: /kantokart/catalog.php?error=Product not available or insufficient stock");
        exit();
    }
}

// Get filter parameters
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, trim($_GET['search'])) : '';
$category_filter = isset($_GET['category']) ? (int)$_GET['category'] : 0;

// Build query
$query = "SELECT p.*, c.category_name, u.full_name as vendor_name 
          FROM products p 
          LEFT JOIN categories c ON p.category_id = c.category_id 
          LEFT JOIN users u ON p.vendor_id = u.user_id 
          WHERE p.status = 'active'";

if (!empty($search)) {
    $query .= " AND p.name LIKE '%$search%'";
}

if ($category_filter > 0) {
    $query .= " AND p.category_id = $category_filter";
}

$query .= " ORDER BY p.date_added DESC";

$products_result = mysqli_query($conn, $query);

// Get all categories for filter
$categories_query = "SELECT * FROM categories ORDER BY category_name";
$categories_result = mysqli_query($conn, $categories_query);
?>
<?php include 'includes/header.php'; ?>

<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2 class="fw-bold">Product Catalog</h2>
            <p class="text-muted">Browse our wide selection of fresh, local products</p>
        </div>
    </div>
    
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php echo htmlspecialchars($_GET['success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?php echo htmlspecialchars($_GET['error']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <!-- Search and Filter -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="" class="row g-3">
                <div class="col-md-5">
                    <input type="text" class="form-control" name="search" placeholder="Search products..." 
                           value="<?php echo htmlspecialchars($search); ?>">
                </div>
                <div class="col-md-5">
                    <select class="form-select" name="category">
                        <option value="0">All Categories</option>
                        <?php
                        mysqli_data_seek($categories_result, 0);
                        while ($cat = mysqli_fetch_assoc($categories_result)):
                        ?>
                        <option value="<?php echo $cat['category_id']; ?>" 
                                <?php echo $category_filter == $cat['category_id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['category_name']); ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Search
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Category Pills -->
    <div class="category-filter mb-4">
        <a href="catalog.php" class="category-pill <?php echo $category_filter == 0 ? 'active' : ''; ?>">
            All Products
        </a>
        <?php
        mysqli_data_seek($categories_result, 0);
        while ($cat = mysqli_fetch_assoc($categories_result)):
        ?>
        <a href="catalog.php?category=<?php echo $cat['category_id']; ?>" 
           class="category-pill <?php echo $category_filter == $cat['category_id'] ? 'active' : ''; ?>">
            <?php echo htmlspecialchars($cat['category_name']); ?>
        </a>
        <?php endwhile; ?>
    </div>
    
    <!-- Products Grid -->
    <div class="row g-4">
        <?php if (mysqli_num_rows($products_result) > 0): ?>
            <?php while ($product = mysqli_fetch_assoc($products_result)): ?>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card product-card">
                    <img src="<?php echo !empty($product['photo']) ? htmlspecialchars($product['photo']) : 'https://via.placeholder.com/300x220?text=No+Image'; ?>" 
                         class="card-img-top" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>">
                    <div class="card-body">
                        <h5 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                        
                        <?php if (!empty($product['description'])): ?>
                        <p class="text-muted small"><?php echo substr(htmlspecialchars($product['description']), 0, 60) . '...'; ?></p>
                        <?php endif; ?>
                        
                        <p class="text-muted small mb-2">
                            <i class="bi bi-shop"></i> <?php echo htmlspecialchars($product['vendor_name']); ?>
                        </p>
                        
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="product-price">₱<?php echo number_format($product['price'], 2); ?></span>
                            <span class="badge <?php echo $product['stock'] > 10 ? 'bg-success' : ($product['stock'] > 0 ? 'bg-warning' : 'bg-danger'); ?> stock-badge">
                                <?php echo $product['stock']; ?> left
                            </span>
                        </div>
                        
                        <?php if (!empty($product['category_name'])): ?>
                        <p class="text-muted small mb-3">
                            <i class="bi bi-tag"></i> <?php echo htmlspecialchars($product['category_name']); ?>
                        </p>
                        <?php endif; ?>
                        
                        <?php if ($product['stock'] > 0): ?>
                            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'customer'): ?>
                            <form action="catalog.php?action=add_to_cart" method="POST">
                                <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
                                <div class="input-group mb-2">
                                    <input type="number" class="form-control" name="quantity" value="1" min="1" 
                                           max="<?php echo $product['stock']; ?>" required>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-cart-plus"></i>
                                    </button>
                                </div>
                            </form>
                            <?php else: ?>
                            <a href="login.php" class="btn btn-outline-primary btn-sm w-100">
                                <i class="bi bi-box-arrow-in-right"></i> Login to Buy
                            </a>
                            <?php endif; ?>
                        <?php else: ?>
                            <button class="btn btn-secondary btn-sm w-100" disabled>Out of Stock</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <i class="bi bi-inbox" style="font-size: 5rem; color: #CCC;"></i>
                <h4 class="mt-3 text-muted">No products found</h4>
                <p class="text-muted">Try adjusting your search or filter criteria</p>
                <a href="catalog.php" class="btn btn-primary mt-3">View All Products</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>