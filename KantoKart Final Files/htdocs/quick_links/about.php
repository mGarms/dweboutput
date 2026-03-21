
<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/dbconnect.php';
require_once __DIR__ . '/../includes/header.php';
$page_title = "About Us - KantoKart";
?>

<!-- Hero Section -->
<section class="hero-section" style="background: linear-gradient(135deg, #2E8B57, #1A5C38); padding: 80px 0; color: white; text-align: center;">
    <div class="container">
        <h1 class="display-3 fw-bold mb-3">🛒 About KantoKart</h1>
        <p class="lead fs-4">Sa Kanto, Lahat Meron!</p>
        <p class="fs-5">Your trusted neighborhood marketplace for fresh, local, and affordable goods</p>
    </div>
</section>

<!-- Our Story Section -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <img src="https://cdn.shopify.com/s/files/1/0789/4941/7307/files/C0432456-A211-43EE-A9BE-2A957B40C42A_600x600.jpg?v=1703025839" 
                     alt="Local Market" class="img-fluid rounded shadow" style="border-radius: 15px !important;">
            </div>
            <div class="col-lg-6">
                <h2 class="fw-bold mb-4" style="color: #2E8B57;">📖 Our Story</h2>
                <p class="lead text-muted mb-3">
                    KantoKart was born from a simple observation: every Filipino neighborhood has a "kanto" — a corner store, 
                    a small market, or a local vendor selling fresh goods. But connecting these local sellers with customers 
                    was always a challenge.
                </p>
                <p class="text-muted mb-3">
                    In 2024, we decided to change that. We created KantoKart to bridge the gap between neighborhood vendors 
                    and customers, making it easier for everyone to buy and sell locally. Whether it's fresh vegetables from 
                    Aling Maria, homemade pastries from the bakery down the street, or organic fruits from local farmers — 
                    KantoKart brings them all together in one convenient platform.
                </p>
                <p class="text-muted">
                    Today, we're proud to support hundreds of local vendors and thousands of satisfied customers across Metro Manila, 
                    helping communities thrive one transaction at a time.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Mission & Vision -->
<section class="py-5" style="background: linear-gradient(to bottom, #f8f9fa, #ffffff);">
    <div class="container">
        <div class="row g-4">
            <!-- Mission -->
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm" style="border-left: 5px solid #2E8B57 !important;">
                    <div class="card-body p-4">
                        <div class="text-center mb-3">
                            <i class="bi bi-bullseye" style="font-size: 3rem; color: #2E8B57;"></i>
                        </div>
                        <h3 class="card-title text-center fw-bold mb-3" style="color: #2E8B57;">Our Mission</h3>
                        <p class="card-text text-muted text-center">
                            To empower local vendors by providing a digital platform that connects them with customers, 
                            making neighborhood commerce accessible, convenient, and sustainable. We aim to support 
                            small businesses, promote local products, and build stronger communities through trade.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Vision -->
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm" style="border-left: 5px solid #F39C12 !important;">
                    <div class="card-body p-4">
                        <div class="text-center mb-3">
                            <i class="bi bi-eye" style="font-size: 3rem; color: #F39C12;"></i>
                        </div>
                        <h3 class="card-title text-center fw-bold mb-3" style="color: #F39C12;">Our Vision</h3>
                        <p class="card-text text-muted text-center">
                            To become the leading neighborhood marketplace in the Philippines, where every local vendor 
                            has a chance to succeed and every customer has easy access to fresh, quality products from 
                            their community. We envision a future where local commerce thrives digitally.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Core Values -->
<section class="py-5 bg-white">
    <div class="container">
        <h2 class="text-center fw-bold mb-5" style="color: #2E8B57;">💎 Our Core Values</h2>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div class="text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-heart-fill" style="font-size: 3rem; color: #E74C3C;"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Community First</h4>
                    <p class="text-muted">
                        We believe in supporting local businesses and building stronger neighborhoods through 
                        commerce and connection.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-shield-check" style="font-size: 3rem; color: #2E8B57;"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Trust & Quality</h4>
                    <p class="text-muted">
                        Every vendor is verified, and every product is checked to ensure our customers get 
                        fresh, quality goods every time.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-lightning-charge-fill" style="font-size: 3rem; color: #F39C12;"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Convenience</h4>
                    <p class="text-muted">
                        We make shopping easy with fast delivery, secure payments, and a user-friendly 
                        platform accessible to everyone.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-wallet2" style="font-size: 3rem; color: #3498DB;"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Affordability</h4>
                    <p class="text-muted">
                        By connecting customers directly with local vendors, we eliminate middlemen and 
                        keep prices fair and accessible.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-recycle" style="font-size: 3rem; color: #27AE60;"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Sustainability</h4>
                    <p class="text-muted">
                        We promote eco-friendly practices, reduce food waste, and encourage local sourcing 
                        for a healthier planet.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-star-fill" style="font-size: 3rem; color: #F1C40F;"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Excellence</h4>
                    <p class="text-muted">
                        We continuously improve our platform, listen to feedback, and strive to provide 
                        the best experience for everyone.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="py-5" style="background: #f8f9fa;">
    <div class="container">
        <h2 class="text-center fw-bold mb-5" style="color: #2E8B57;">🌟 Why Choose KantoKart?</h2>
        
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <i class="bi bi-check-circle-fill" style="font-size: 2.5rem; color: #27AE60;"></i>
                        <h5 class="mt-3 fw-bold">Verified Vendors</h5>
                        <p class="text-muted small">All sellers are approved and verified by our admin team</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <i class="bi bi-truck" style="font-size: 2.5rem; color: #3498DB;"></i>
                        <h5 class="mt-3 fw-bold">Fast Delivery</h5>
                        <p class="text-muted small">Same-day delivery available for most neighborhoods</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <i class="bi bi-basket" style="font-size: 2.5rem; color: #F39C12;"></i>
                        <h5 class="mt-3 fw-bold">Fresh Products</h5>
                        <p class="text-muted small">Direct from local farmers and vendors daily</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <i class="bi bi-shield-lock" style="font-size: 2.5rem; color: #E74C3C;"></i>
                        <h5 class="mt-3 fw-bold">Secure Payments</h5>
                        <p class="text-muted small">Safe and encrypted transaction processing</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-5 text-center" style="background: linear-gradient(135deg, #2E8B57, #1A5C38); color: white;">
    <div class="container">
        <h2 class="display-5 fw-bold mb-4">Ready to Experience the KantoKart Difference?</h2>
        <p class="lead mb-4">Join thousands of happy customers and vendors today!</p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="<?php echo url('../catalog.php'); ?>" class="btn btn-light btn-lg">
                <i class="bi bi-basket"></i> Start Shopping
            </a>
            <a href="<?php echo url('../register.php?type=vendor'); ?>" class="btn btn-warning btn-lg">
                <i class="bi bi-shop"></i> Become a Vendor
            </a>
            <a href="<?php echo url('contact.php'); ?>" class="btn btn-outline-light btn-lg">
                <i class="bi bi-envelope"></i> Contact Us
            </a>
        </div>
    </div>
</section>

