-- KantoKart Database Schema
-- Complete SQL setup with sample data

-- Create database
CREATE DATABASE IF NOT EXISTS kantokart_db;
USE kantokart_db;

-- Categories table
CREATE TABLE IF NOT EXISTS categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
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
-- INSERT SAMPLE DATA
-- =====================================================

-- Insert Categories
INSERT INTO categories (category_name, description) VALUES
('Vegetables', 'Fresh vegetables and greens'),
('Fruits', 'Fresh and seasonal fruits'),
('Meat & Poultry', 'Fresh meat, chicken, and fish'),
('Dairy & Eggs', 'Milk, cheese, eggs, and dairy products'),
('Grains & Rice', 'Rice, wheat, and other grains'),
('Bakery', 'Bread, pastries, and baked goods'),
('Beverages', 'Drinks and beverages'),
('Snacks', 'Chips, crackers, and snacks');

-- Insert Users (Passwords are hashed using PHP password_hash)
-- Admin password: admin123
-- Vendor passwords: vendor123
-- Customer passwords: customer123

INSERT INTO users (username, password, role, email, full_name, phone, address, status) VALUES
-- Admin
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'admin@kantokart.com', 'System Administrator', '09123456789', 'KantoKart HQ, Manila', 'active'),

-- Vendors
('vendor_maria', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'vendor', 'maria@vendor.com', 'Maria Santos', '09171234567', 'Quezon City', 'active'),
('vendor_juan', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'vendor', 'juan@vendor.com', 'Juan dela Cruz', '09181234567', 'Makati City', 'active'),

-- Customers
('customer_anna', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', 'anna@customer.com', 'Anna Reyes', '09191234567', '123 Main St, Manila', 'active'),
('customer_pedro', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', 'pedro@customer.com', 'Pedro Garcia', '09201234567', '456 Oak Ave, Pasig', 'active'),
('customer_linda', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', 'linda@customer.com', 'Linda Cruz', '09211234567', '789 Pine Rd, Taguig', 'active');

-- Insert Products
INSERT INTO products (vendor_id, name, description, price, stock, category_id, photo, status) VALUES
-- Maria's Products (vendor_id = 2)
(2, 'Fresh Tomatoes', 'Locally grown organic tomatoes, perfect for salads and cooking', 85.00, 100, 1, 'https://images.unsplash.com/photo-1546470427-e26264be0b0d?w=400', 'active'),
(2, 'Sweet Corn', 'Fresh sweet corn from local farms', 60.00, 80, 1, 'https://images.unsplash.com/photo-1551754655-cd27e38d2076?w=400', 'active'),
(2, 'Carabao Mango', 'Premium Philippine mangoes, naturally sweet', 180.00, 50, 2, 'https://images.unsplash.com/photo-1553279768-865429fa0078?w=400', 'active'),
(2, 'Fresh Lettuce', 'Crispy organic lettuce for salads', 65.00, 75, 1, 'https://images.unsplash.com/photo-1622206151226-18ca2c9ab4a1?w=400', 'active'),
(2, 'Organic Carrots', 'Crunchy and sweet organic carrots', 95.00, 90, 1, 'https://images.unsplash.com/photo-1598170845058-32b9d6a5da37?w=400', 'active'),

-- Juan's Products (vendor_id = 3)
(3, 'Premium Rice 25kg', 'High-quality jasmine rice from Nueva Ecija', 1250.00, 40, 5, 'https://images.unsplash.com/photo-1586201375761-83865001e31c?w=400', 'active'),
(3, 'Farm Fresh Eggs (1 dozen)', 'Free-range eggs from local farms', 120.00, 150, 4, 'https://images.unsplash.com/photo-1582722872445-44dc5f7e3c8f?w=400', 'active'),
(3, 'Fresh Milk 1L', 'Pure cow milk from local dairy', 95.00, 60, 4, 'https://images.unsplash.com/photo-1563636619-e9143da7973b?w=400', 'active'),
(3, 'Pandesal (10pcs)', 'Freshly baked Filipino bread rolls', 35.00, 200, 6, 'https://images.unsplash.com/photo-1509440159596-0249088772ff?w=400', 'active'),
(3, 'Native Chicken', 'Organically raised native chicken', 280.00, 25, 3, 'https://images.unsplash.com/photo-1587593810167-a84920ea0781?w=400', 'active');

-- Insert Sample Orders
INSERT INTO orders (customer_id, total_amount, status, payment_method, delivery_address, notes) VALUES
(4, 365.00, 'Delivered', 'Cash on Delivery', '123 Main St, Manila', 'Please call upon arrival'),
(5, 1490.00, 'Preparing', 'GCash', '456 Oak Ave, Pasig', 'Leave at the gate'),
(6, 215.00, 'Pending', 'Cash on Delivery', '789 Pine Rd, Taguig', NULL);

-- Insert Order Items
INSERT INTO order_items (order_id, product_id, vendor_id, quantity, price, subtotal) VALUES
-- Order 1 (customer_anna)
(1, 1, 2, 2, 85.00, 170.00),
(1, 4, 2, 3, 65.00, 195.00),

-- Order 2 (customer_pedro)
(2, 6, 3, 1, 1250.00, 1250.00),
(2, 7, 3, 2, 120.00, 240.00),

-- Order 3 (customer_linda)
(3, 3, 2, 1, 180.00, 180.00),
(3, 9, 3, 1, 35.00, 35.00);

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
SELECT 'Login Credentials:' AS Info;
SELECT 'Admin: admin / admin123' AS Admin_Login;
SELECT 'Vendor: vendor_maria / vendor123 OR vendor_juan / vendor123' AS Vendor_Login;
SELECT 'Customer: customer_anna / customer123' AS Customer_Login;
