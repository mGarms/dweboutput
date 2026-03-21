<?php
include __DIR__ . '/../includes/config.php';
include __DIR__ . '/../includes/dbconnect.php';

$page_title = "Seller Guide - KantoKart";
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero-section" style="background: linear-gradient(135deg, #F39C12, #E67E22); padding: 80px 0; color: white; text-align: center;">
    <div class="container">
        <h1 class="display-3 fw-bold mb-3">📚 Seller Guide</h1>
        <p class="lead fs-4">Your Complete Guide to Selling on KantoKart</p>
        <p class="fs-5">Start your online business journey in just 5 easy steps!</p>
    </div>
</section>

<!-- Introduction -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h2 class="fw-bold mb-4" style="color: #F39C12;">🚀 Why Sell on KantoKart?</h2>
                <p class="lead text-muted mb-4">
                    Join hundreds of successful vendors already earning on our platform. Whether you're a farmer, 
                    baker, small business owner, or home-based seller — KantoKart is your gateway to thousands of 
                    customers in your neighborhood!
                </p>
                
                <div class="row g-3 mt-4">
                    <div class="col-md-4">
                        <div class="p-3">
                            <h3 class="fw-bold text-success">1000+</h3>
                            <p class="text-muted mb-0">Active Customers</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3">
                            <h3 class="fw-bold text-success">₱500K+</h3>
                            <p class="text-muted mb-0">Monthly Sales</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3">
                            <h3 class="fw-bold text-success">4.8⭐</h3>
                            <p class="text-muted mb-0">Vendor Rating</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Step-by-Step Guide -->
<section class="py-5" style="background: #f8f9fa;">
    <div class="container">
        <h2 class="text-center fw-bold mb-5" style="color: #F39C12;">📋 How to Start Selling</h2>
        
        <!-- Step 1 -->
        <div class="row align-items-center mb-5 pb-5 border-bottom">
            <div class="col-md-6 mb-4 mb-md-0">
                <div class="d-flex align-items-start">
                    <div class="flex-shrink-0">
                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" 
                             style="width: 60px; height: 60px; font-size: 1.5rem; font-weight: bold;">
                            1
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-4">
                        <h3 class="fw-bold mb-3" style="color: #2E8B57;">📝 Register as a Vendor</h3>
                        <p class="text-muted mb-3">
                            Click the <strong>"Register"</strong> button and select <strong>"Vendor"</strong> account type. 
                            Fill in your business details including name, email, phone number, and address.
                        </p>
                        <ul class="text-muted">
                            <li>Provide accurate business information</li>
                            <li>Use a valid email address (you'll receive approval notification)</li>
                            <li>Create a strong password (8+ characters, uppercase, lowercase, special character)</li>
                            <li>Agree to our Terms of Service</li>
                        </ul>
                        <a href="<?php echo url('register.php?type=vendor'); ?>" class="btn btn-success">
                            <i class="bi bi-person-plus"></i> Register Now
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4" style="background: linear-gradient(135deg, #f8f9fa, #ffffff);">
                        <h5 class="fw-bold mb-3"><i class="bi bi-info-circle text-primary"></i> Registration Tips</h5>
                        <ul class="mb-0 text-muted small">
                            <li>Use your business name as username</li>
                            <li>Double-check your email for typos</li>
                            <li>Keep your login credentials safe</li>
                            <li>Provide complete address for delivery coordination</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Step 2 -->
        <div class="row align-items-center mb-5 pb-5 border-bottom flex-md-row-reverse">
            <div class="col-md-6 mb-4 mb-md-0">
                <div class="d-flex align-items-start">
                    <div class="flex-shrink-0">
                        <div class="rounded-circle bg-warning text-white d-flex align-items-center justify-content-center" 
                             style="width: 60px; height: 60px; font-size: 1.5rem; font-weight: bold;">
                            2
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-4">
                        <h3 class="fw-bold mb-3" style="color: #F39C12;">⏳ Wait for Admin Approval</h3>
                        <p class="text-muted mb-3">
                            After registration, our admin team will review your application. This usually takes 
                            <strong>24-48 hours</strong>. You'll receive an email notification once approved.
                        </p>
                        <ul class="text-muted">
                            <li>Check your email regularly for approval notification</li>
                            <li>If not approved within 48 hours, contact support</li>
                            <li>Your account status will show as "Pending" during review</li>
                            <li>You won't be able to login until approved</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="alert alert-warning border-0 shadow-sm">
                    <h5 class="fw-bold mb-3"><i class="bi bi-clock-history"></i> What Happens During Review?</h5>
                    <p class="mb-2 small">Our team verifies:</p>
                    <ul class="mb-0 small">
                        <li>Business legitimacy and contact details</li>
                        <li>Compliance with our vendor policies</li>
                        <li>Product category eligibility</li>
                        <li>No duplicate or fraudulent accounts</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Step 3 -->
        <div class="row align-items-center mb-5 pb-5 border-bottom">
            <div class="col-md-6 mb-4 mb-md-0">
                <div class="d-flex align-items-start">
                    <div class="flex-shrink-0">
                        <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center" 
                             style="width: 60px; height: 60px; font-size: 1.5rem; font-weight: bold;">
                            3
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-4">
                        <h3 class="fw-bold mb-3" style="color: #27AE60;">📦 Add Your Products</h3>
                        <p class="text-muted mb-3">
                            Once approved, login to your <strong>Vendor Dashboard</strong> and start adding products. 
                            Click <strong>"Add Product"</strong> and fill in the details.
                        </p>
                        <ul class="text-muted">
                            <li>Product name and detailed description</li>
                            <li>Competitive pricing in Philippine Pesos (₱)</li>
                            <li>Available stock quantity</li>
                            <li>Select appropriate category (Vegetables, Fruits, Meat, etc.)</li>
                            <li>Add product image URL (use high-quality photos)</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4" style="background: linear-gradient(135deg, #d4edda, #ffffff);">
                        <h5 class="fw-bold mb-3"><i class="bi bi-lightbulb text-success"></i> Product Listing Best Practices</h5>
                        <ul class="mb-0 text-muted small">
                            <li><strong>Clear Photos:</strong> Use well-lit, high-resolution images</li>
                            <li><strong>Honest Descriptions:</strong> Describe accurately (size, freshness, origin)</li>
                            <li><strong>Fair Pricing:</strong> Research market prices first</li>
                            <li><strong>Stock Management:</strong> Keep quantities updated</li>
                            <li><strong>Keywords:</strong> Use searchable product names</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Step 4 -->
        <div class="row align-items-center mb-5 pb-5 border-bottom flex-md-row-reverse">
            <div class="col-md-6 mb-4 mb-md-0">
                <div class="d-flex align-items-start">
                    <div class="flex-shrink-0">
                        <div class="rounded-circle bg-info text-white d-flex align-items-center justify-content-center" 
                             style="width: 60px; height: 60px; font-size: 1.5rem; font-weight: bold;">
                            4
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-4">
                        <h3 class="fw-bold mb-3" style="color: #3498DB;">🚚 Manage Orders & Deliveries</h3>
                        <p class="text-muted mb-3">
                            When customers place orders, you'll see them in your <strong>"Orders"</strong> section. 
                            Update order status, coordinate delivery, and keep customers informed.
                        </p>
                        <ul class="text-muted">
                            <li><strong>Check orders daily</strong> in your dashboard</li>
                            <li><strong>Update status:</strong> Pending → Processing → Delivered</li>
                            <li><strong>Coordinate delivery</strong> with customers via phone/SMS</li>
                            <li><strong>Maintain quality</strong> during packaging and transport</li>
                            <li><strong>Respond quickly</strong> to customer inquiries</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4" style="background: linear-gradient(135deg, #d1ecf1, #ffffff);">
                        <h5 class="fw-bold mb-3"><i class="bi bi-box-seam text-info"></i> Order Fulfillment Tips</h5>
                        <ul class="mb-0 text-muted small">
                            <li>Pack products securely to prevent damage</li>
                            <li>Include a packing list or invoice</li>
                            <li>Deliver within promised timeframe</li>
                            <li>Handle returns/complaints professionally</li>
                            <li>Ask for customer feedback to improve</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Step 5 -->
        <div class="row align-items-center">
            <div class="col-md-6 mb-4 mb-md-0">
                <div class="d-flex align-items-start">
                    <div class="flex-shrink-0">
                        <div class="rounded-circle text-white d-flex align-items-center justify-content-center" 
                             style="width: 60px; height: 60px; font-size: 1.5rem; font-weight: bold; background: linear-gradient(135deg, #F39C12, #E67E22);">
                            5
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-4">
                        <h3 class="fw-bold mb-3" style="color: #F39C12;">💰 Track Your Earnings</h3>
                        <p class="text-muted mb-3">
                            Monitor your sales performance, revenue, and order statistics directly from your dashboard. 
                            View detailed reports and grow your business with data-driven insights.
                        </p>
                        <ul class="text-muted">
                            <li>View total sales and revenue in real-time</li>
                            <li>Track pending, completed, and cancelled orders</li>
                            <li>Analyze top-selling products</li>
                            <li>Monitor inventory levels</li>
                            <li>Export reports for accounting purposes</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4" style="background: linear-gradient(135deg, #fff3cd, #ffffff);">
                        <h5 class="fw-bold mb-3"><i class="bi bi-graph-up-arrow text-warning"></i> Grow Your Sales</h5>
                        <ul class="mb-0 text-muted small">
                            <li>Keep products in stock to avoid lost sales</li>
                            <li>Offer competitive prices</li>
                            <li>Respond quickly to customer messages</li>
                            <li>Maintain high product quality</li>
                            <li>Get positive reviews from satisfied customers</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQs -->
<section class="py-5 bg-white">
    <div class="container">
        <h2 class="text-center fw-bold mb-5" style="color: #F39C12;">❓ Frequently Asked Questions</h2>
        
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion" id="faqAccordion">
                    <!-- FAQ 1 -->
                    <div class="accordion-item border-0 shadow-sm mb-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                <i class="bi bi-question-circle me-2 text-primary"></i>
                                How much does it cost to sell on KantoKart?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Registration and listing products is <strong>completely FREE</strong>. We only charge a small 
                                commission (5-10%) on completed sales to maintain the platform and provide support.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 2 -->
                    <div class="accordion-item border-0 shadow-sm mb-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                <i class="bi bi-question-circle me-2 text-primary"></i>
                                How do I set prices for my products?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Research similar products on the platform and in your local market. Set competitive prices that 
                                cover your costs plus a reasonable profit margin. Consider delivery fees, packaging, and platform 
                                commission when pricing.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 3 -->
                    <div class="accordion-item border-0 shadow-sm mb-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                <i class="bi bi-question-circle me-2 text-primary"></i>
                                When and how do I get paid?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Payments are processed weekly or bi-weekly via bank transfer or GCash. Once an order is marked as 
                                "Delivered" and the customer confirms receipt, funds are released to your account within 3-5 business days.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 4 -->
                    <div class="accordion-item border-0 shadow-sm mb-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                <i class="bi bi-question-circle me-2 text-primary"></i>
                                What products can I sell?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                You can sell fresh produce, baked goods, packaged foods, beverages, and other grocery items. 
                                Prohibited items include alcohol, tobacco, medicines, and any illegal goods. Contact us if you're 
                                unsure about a specific product.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 5 -->
                    <div class="accordion-item border-0 shadow-sm mb-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                                <i class="bi bi-question-circle me-2 text-primary"></i>
                                Who handles delivery?
                            </button>
                        </h2>
                        <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Vendors are responsible for delivery or can coordinate with local delivery services. We provide 
                                customer contact details for direct coordination. In the future, we plan to offer integrated 
                                delivery services.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 6 -->
                    <div class="accordion-item border-0 shadow-sm">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq6">
                                <i class="bi bi-question-circle me-2 text-primary"></i>
                                What if I need help or support?
                            </button>
                        </h2>
                        <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Our support team is available via email at <strong>vendor@kantokart.com</strong> or through the 
                                <a href="<?php echo url('contact.php'); ?>">Contact Us</a> page. We typically respond within 24 hours.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-5 text-center" style="background: linear-gradient(135deg, #F39C12, #E67E22); color: white;">
    <div class="container">
        <h2 class="display-5 fw-bold mb-4">Ready to Start Selling?</h2>
        <p class="lead mb-4">Join our growing community of successful vendors today!</p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="<?php echo url('../register.php?type=vendor'); ?>" class="btn btn-light btn-lg">
                <i class="bi bi-shop"></i> Register as Vendor
            </a>
            <a href="<?php echo url('contact.php'); ?>" class="btn btn-outline-light btn-lg">
                <i class="bi bi-envelope"></i> Contact Support
            </a>
        </div>
    </div>
</section>

