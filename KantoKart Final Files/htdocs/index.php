<?php
session_start();
include 'includes/dbconnect.php';

$page_title = "Home";
?>
<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h1>KantoKart</h1>
                <p class="tagline">Sa Bawat Kanto, Hatid ang Panalo!</p>
                <a href="catalog.php" class="cta-button">
                    <i class="bi bi-basket"></i> Shop Now
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Featured Categories with Background -->
<section class="categories-section py-5">
    <div class="container">
        <h2 class="text-center mb-4 fw-bold text-black">Shop by Category</h2>
        
        <div class="row g-4">
            <?php
            $categories_query = "SELECT * FROM categories LIMIT 8";
            $categories_result = mysqli_query($conn, $categories_query);
            
            while ($category = mysqli_fetch_assoc($categories_result)):
            ?>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <a href="catalog.php?category=<?php echo $category['category_id']; ?>" class="category-card text-decoration-none">
                    <div class="card shadow border-0" style="overflow: hidden; border-radius: 15px; height: 200px;">
                        <img src="<?php echo htmlspecialchars($category['image_url']); ?>" 
                             class="card-img" 
                             alt="<?php echo htmlspecialchars($category['category_name']); ?>"
                             style="height: 100%; object-fit: cover;">
                        <div class="card-img-overlay d-flex align-items-center justify-content-center" 
                             style="background: linear-gradient(to bottom, rgba(0,0,0,0.3), rgba(0,0,0,0.7));">
                            <h4 class="text-white fw-bold text-center">
                                <?php echo htmlspecialchars($category['category_name']); ?>
                            </h4>
                        </div>
                    </div>
                </a>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="py-5 bg-white">
    <div class="container">
        <h2 class="text-center mb-4 fw-bold">Featured Products</h2>
        
        <?php
        // Display any messages
        if (isset($_GET['success'])) {
            echo '<div class="alert alert-success alert-dismissible fade show">' . htmlspecialchars($_GET['success']) . '</div>';
        }
        if (isset($_GET['error'])) {
            echo '<div class="alert alert-danger alert-dismissible fade show">' . htmlspecialchars($_GET['error']) . '</div>';
        }
        ?>
        
        <div class="row g-4">
            <?php
            $products_query = "SELECT p.*, c.category_name, u.full_name as vendor_name 
                              FROM products p 
                              LEFT JOIN categories c ON p.category_id = c.category_id 
                              LEFT JOIN users u ON p.vendor_id = u.user_id 
                              WHERE p.status = 'active' AND p.stock > 0
                              ORDER BY p.date_added DESC 
                              LIMIT 8";
            $products_result = mysqli_query($conn, $products_query);
            
            if (mysqli_num_rows($products_result) > 0):
                while ($product = mysqli_fetch_assoc($products_result)):
            ?>
            <div class="col-lg-3 col-md-6">
                <div class="card product-card">
                    <img src="<?php echo !empty($product['photo']) ? htmlspecialchars($product['photo']) : 'https://via.placeholder.com/300x220?text=No+Image'; ?>" 
                         class="card-img-top" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>">
                    <div class="card-body">
                        <h5 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                        <p class="text-muted small mb-2">
                            <i class="bi bi-shop"></i> <?php echo htmlspecialchars($product['vendor_name']); ?>
                        </p>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="product-price">₱<?php echo number_format($product['price'], 2); ?></span>
                            <span class="badge <?php echo $product['stock'] > 10 ? 'bg-success' : 'bg-warning'; ?> stock-badge">
                                <?php echo $product['stock']; ?> in stock
                            </span>
                        </div>
                        <?php if (!empty($product['category_name'])): ?>
                        <p class="text-muted small mb-3">
                            <i class="bi bi-tag"></i> <?php echo htmlspecialchars($product['category_name']); ?>
                        </p>
                        <?php endif; ?>
                        
                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'customer'): ?>
                        <form action="catalog.php" method="POST" class="d-grid">
                            <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="bi bi-cart-plus"></i> Add to Cart
                            </button>
                        </form>
                        <?php else: ?>
                        <a href="login.php" class="btn btn-outline-primary btn-sm d-block">
                            <i class="bi bi-box-arrow-in-right"></i> Login to Buy
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php 
                endwhile;
            else:
            ?>
            <div class="col-12 text-center py-5">
                <i class="bi bi-inbox" style="font-size: 4rem; color: #CCC;"></i>
                <p class="text-muted mt-3">No products available yet. Check back soon!</p>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="text-center mt-4">
            <a href="catalog.php" class="btn btn-primary btn-lg">
                View All Products <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold">Why Choose KantoKart?</h2>
        
        <div class="row g-4 text-center">
            <div class="col-lg-3 col-md-6">
                <div class="card dashboard-card card-green">
                    <div class="card-body">
                        <i class="bi bi-truck" style="font-size: 3rem;"></i>
                        <h5 class="mt-3">Fast Delivery</h5>
                        <p>Get your orders delivered quickly to your doorstep</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="card dashboard-card card-orange">
                    <div class="card-body">
                        <i class="bi bi-shield-check" style="font-size: 3rem;"></i>
                        <h5 class="mt-3">Fresh Products</h5>
                        <p>Only the freshest products from local vendors</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="card dashboard-card card-blue">
                    <div class="card-body">
                        <i class="bi bi-people" style="font-size: 3rem;"></i>
                        <h5 class="mt-3">Support Local</h5>
                        <p>Help local vendors and farmers grow their business</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="card dashboard-card card-red">
                    <div class="card-body">
                        <i class="bi bi-cash-coin" style="font-size: 3rem;"></i>
                        <h5 class="mt-3">Best Prices</h5>
                        <p>Competitive prices directly from vendors</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>