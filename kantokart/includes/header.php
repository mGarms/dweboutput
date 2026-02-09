<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$is_logged_in = isset($_SESSION['user_id']);
$user_role = $is_logged_in ? $_SESSION['role'] : null;
$username = $is_logged_in ? $_SESSION['username'] : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - KantoKart' : 'KantoKart - Your Neighborhood Market'; ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo isset($css_path) ? $css_path : 'assets/css/style.css'; ?>">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="<?php echo $is_logged_in && $user_role === 'vendor' ? 'vendor/dashboard.php' : ($is_logged_in && $user_role === 'admin' ? 'admin/dashboard.php' : 'index.php'); ?>">
                <i class="bi bi-cart-check-fill"></i>
                <strong>KantoKart</strong>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <?php if (!$is_logged_in || $user_role === 'customer'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php"><i class="bi bi-house-door"></i> Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="catalog.php"><i class="bi bi-grid"></i> Shop</a>
                    </li>
                    <?php endif; ?>
                    
                    <?php if ($is_logged_in && $user_role === 'vendor'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="vendor/dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="vendor/add_product.php"><i class="bi bi-plus-circle"></i> Add Product</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="vendor/view_orders.php"><i class="bi bi-box-seam"></i> Orders</a>
                    </li>
                    <?php endif; ?>
                    
                    <?php if ($is_logged_in && $user_role === 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="admin/dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin/manage_users.php"><i class="bi bi-people"></i> Users</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin/reports.php"><i class="bi bi-graph-up"></i> Reports</a>
                    </li>
                    <?php endif; ?>
                </ul>
                
                <ul class="navbar-nav">
                    <?php if ($is_logged_in && $user_role === 'customer'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="cart/view_cart.php">
                            <i class="bi bi-cart3"></i> Cart
                            <?php
                            // Get cart count
                            if (isset($conn)) {
                                $user_id = $_SESSION['user_id'];
                                $cart_query = "SELECT SUM(quantity) as total FROM cart WHERE user_id = ?";
                                $stmt = mysqli_prepare($conn, $cart_query);
                                mysqli_stmt_bind_param($stmt, "i", $user_id);
                                mysqli_stmt_execute($stmt);
                                $result = mysqli_stmt_get_result($stmt);
                                $cart_data = mysqli_fetch_assoc($result);
                                $cart_count = $cart_data['total'] ?? 0;
                                if ($cart_count > 0) {
                                    echo '<span class="badge bg-danger ms-1">' . $cart_count . '</span>';
                                }
                            }
                            ?>
                        </a>
                    </li>
                    <?php endif; ?>
                    
                    <?php if ($is_logged_in): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($username); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <?php if ($user_role === 'customer'): ?>
                            <li><a class="dropdown-item" href="customer/orders.php"><i class="bi bi-box"></i> My Orders</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <?php endif; ?>
                            <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                        </ul>
                    </li>
                    <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php"><i class="bi bi-box-arrow-in-right"></i> Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn-register" href="register.php">Register</a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>