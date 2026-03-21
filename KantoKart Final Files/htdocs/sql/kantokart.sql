-- KantoKart Database Schema
-- Tables only — no sample data

-- Create database
CREATE DATABASE IF NOT EXISTS kantokart_db;
USE kantokart_db;

-- Categories table
CREATE TABLE IF NOT EXISTS categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    image_url VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Users table (Admin, Vendor, Customer)
CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'vendor', 'customer') NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    full_name VARCHAR(255),
    phone VARCHAR(20),
    address TEXT,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_role (role),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Products table
CREATE TABLE IF NOT EXISTS products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    vendor_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    stock INT DEFAULT 0,
    category_id INT,
    photo VARCHAR(500),
    status ENUM('active', 'inactive') DEFAULT 'active',
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(category_id) ON DELETE SET NULL,
    INDEX idx_vendor (vendor_id),
    INDEX idx_category (category_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    status ENUM('Pending', 'Preparing', 'Delivered', 'Cancelled') DEFAULT 'Pending',
    payment_method VARCHAR(50),
    delivery_address TEXT,
    notes TEXT,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_customer (customer_id),
    INDEX idx_status (status),
    INDEX idx_date (order_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Order Items table
CREATE TABLE IF NOT EXISTS order_items (
    order_item_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    vendor_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    subtotal DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE,
    FOREIGN KEY (vendor_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_order (order_id),
    INDEX idx_product (product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Cart table (for session-based cart)
CREATE TABLE IF NOT EXISTS cart (
    cart_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_product (user_id, product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- ESSENTIAL CATEGORIES (Required for system to function)
-- =====================================================

INSERT IGNORE INTO categories (category_name, description, image_url) VALUES
('Vegetables', 'Fresh vegetables and greens', 'https://images.unsplash.com/photo-1540420773420-3366772f4999?w=500'),
('Fruits', 'Fresh and seasonal fruits', 'https://images.unsplash.com/photo-1610832958506-aa56368176cf?w=500'),
('Meat & Poultry', 'Fresh meat, chicken, and fish', 'https://images.unsplash.com/photo-1607623814075-e51df1bdc82f?w=500'),
('Dairy & Eggs', 'Milk, cheese, eggs, and dairy products', 'https://images.unsplash.com/photo-1628088062854-d1870b4553da?w=500'),
('Grains & Rice', 'Rice, wheat, and other grains', 'https://images.unsplash.com/photo-1586201375761-83865001e31c?w=500'),
('Bakery', 'Bread, pastries, and baked goods', 'https://images.unsplash.com/photo-1509440159596-0249088772ff?w=500'),
('Beverages', 'Drinks and beverages', 'https://images.unsplash.com/photo-1437418747212-8d9709afab22?w=500'),
('Snacks', 'Chips, crackers, and snacks', 'https://images.unsplash.com/photo-1599490659213-e2b9527bd087?w=500');

-- =====================================================
-- DEFAULT ADMIN ACCOUNT
-- Username: admin
-- Password: Admin@123
-- =====================================================

INSERT IGNORE INTO users (username, password, role, email, full_name, status) VALUES
('admin', '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcfl7p92ldGxad68LJZdL17lhWy', 'admin', 'admin@kantokart.com', 'System Administrator', 'active');

-- Create a view for easy sales reporting
CREATE OR REPLACE VIEW sales_summary AS
SELECT 
    p.vendor_id,
    u.full_name AS vendor_name,
    p.product_id,
    p.name AS product_name,
    SUM(oi.quantity) AS total_sold,
    SUM(oi.subtotal) AS total_revenue
FROM order_items oi
JOIN products p ON oi.product_id = p.product_id
JOIN users u ON p.vendor_id = u.user_id
GROUP BY p.vendor_id, p.product_id;

-- Display setup confirmation
SELECT 'KantoKart database setup completed successfully!' AS Status;
SELECT 'Admin Login: admin / admin123' AS Admin_Login;
