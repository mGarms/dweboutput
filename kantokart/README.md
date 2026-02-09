# KantoKart - Online Marketplace Platform

**Tagline:** "Your Neighborhood Market — Fresh, Fast, and Local"

KantoKart is a complete online marketplace platform built with PHP and MySQL that connects local vendors (farmers, small stores, home sellers) with customers in a digital marketplace environment.

---

## 📋 Table of Contents

- [Features](#features)
- [System Requirements](#system-requirements)
- [Installation Guide](#installation-guide)
- [Database Setup](#database-setup)
- [Project Structure](#project-structure)
- [User Roles & Permissions](#user-roles--permissions)
- [Usage Guide](#usage-guide)
- [Demo Credentials](#demo-credentials)
- [Screenshots](#screenshots)
- [Technical Details](#technical-details)
- [Troubleshooting](#troubleshooting)
- [Future Enhancements](#future-enhancements)

---

## ✨ Features

### For All Users
- ✅ User registration and login with role selection (Vendor/Customer)
- ✅ Secure password hashing using PHP's `password_hash()`
- ✅ Session-based authentication system
- ✅ Responsive design using Bootstrap 5
- ✅ Clean, modern interface with consistent navigation

### For Customers
- 🛒 Browse products by category
- 🔍 Search and filter products
- 🛍️ Add items to shopping cart
- 💳 Checkout with delivery address
- 📦 View order history and status
- 📍 Track order status (Pending, Preparing, Delivered)

### For Vendors
- 📊 Vendor dashboard with sales analytics
- ➕ Add new products with images
- ✏️ Edit or delete existing products
- 📦 View and manage orders
- 📈 Update order status
- 💰 Track sales and revenue

### For Administrators
- 👥 Manage all users (activate/deactivate)
- 📊 View comprehensive dashboard
- 📈 Generate sales reports
- 🏆 View top-selling products
- 🎯 Monitor vendor performance
- 📉 View sales by category

---

## 💻 System Requirements

- **Web Server:** Apache 2.4+ (XAMPP/WAMP/LAMP recommended)
- **PHP:** Version 7.4 or higher
- **MySQL:** Version 5.7 or higher (or MariaDB)
- **Browser:** Modern web browser (Chrome, Firefox, Safari, Edge)

---

## 🚀 Installation Guide

### Step 1: Install XAMPP/WAMP

1. Download XAMPP from [https://www.apachefriends.org/](https://www.apachefriends.org/)
2. Install XAMPP to your preferred location (e.g., `C:\xampp`)
3. Start Apache and MySQL services from XAMPP Control Panel

### Step 2: Extract Project Files

1. Download or clone the KantoKart project
2. Extract the `kantokart` folder to your web server directory:
   - **XAMPP:** `C:\xampp\htdocs\kantokart`
   - **WAMP:** `C:\wamp64\www\kantokart`
   - **Linux:** `/var/www/html/kantokart`

### Step 3: Configure Database Connection

1. Open `includes/dbconnect.php`
2. Update the database credentials if needed:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'kantokart_db');
   ```

---

## 🗄️ Database Setup

### Option 1: Using phpMyAdmin (Recommended)

1. Open your browser and go to `http://localhost/phpmyadmin`
2. Click on "Import" tab
3. Choose file: `sql/kantokart.sql`
4. Click "Go" to import

### Option 2: Using MySQL Command Line

```bash
mysql -u root -p
CREATE DATABASE kantokart_db;
USE kantokart_db;
SOURCE /path/to/kantokart/sql/kantokart.sql;
```

### What Gets Created:

The SQL file will create:
- ✅ Database: `kantokart_db`
- ✅ Tables: users, products, orders, order_items, cart, categories
- ✅ 8 categories (Vegetables, Fruits, Meat & Poultry, etc.)
- ✅ 1 admin user
- ✅ 2 vendor users
- ✅ 3 customer users
- ✅ 10 sample products
- ✅ 3 sample orders with items

---

## 📁 Project Structure

```
kantokart/
├── index.php                 # Homepage/Landing page
├── login.php                 # Login page for all users
├── register.php             # Registration page (vendor/customer)
├── logout.php               # Logout handler
├── catalog.php              # Product catalog with search/filter
│
├── cart/
│   ├── view_cart.php        # Shopping cart page
│   └── checkout.php         # Checkout and order placement
│
├── customer/
│   └── orders.php           # Customer order history
│
├── vendor/
│   ├── dashboard.php        # Vendor dashboard
│   ├── add_product.php      # Add new product
│   ├── edit_product.php     # Edit/delete product
│   └── view_orders.php      # View and update orders
│
├── admin/
│   ├── dashboard.php        # Admin dashboard
│   ├── manage_users.php     # User management
│   └── reports.php          # Sales reports & analytics
│
├── includes/
│   ├── dbconnect.php        # Database connection
│   ├── header.php           # Common header with navigation
│   ├── footer.php           # Common footer
│   └── auth_check.php       # Authentication helpers
│
├── assets/
│   ├── css/
│   │   └── style.css        # Custom CSS styles
│   ├── js/
│   │   └── script.js        # JavaScript functions
│   └── images/              # Image uploads (if local)
│
├── sql/
│   └── kantokart.sql        # Database schema with sample data
│
└── README.md                # This file
```

---

## 👥 User Roles & Permissions

### Admin
- Full system access
- User management (activate/deactivate)
- View all products and orders
- Generate comprehensive reports
- Cannot be deactivated by other admins

### Vendor
- Product management (CRUD operations)
- Order management (view and update status)
- Sales dashboard
- Revenue tracking
- Can only manage own products

### Customer
- Browse and search products
- Shopping cart functionality
- Place orders
- View order history
- Track order status

---

## 📖 Usage Guide

### For First-Time Users

1. **Access the Application:**
   ```
   http://localhost/kantokart/
   ```

2. **Login with Demo Credentials:**
   - See [Demo Credentials](#demo-credentials) section below

3. **For Customers:**
   - Browse products in catalog
   - Add items to cart
   - Proceed to checkout
   - View order history

4. **For Vendors:**
   - Add products with details and images
   - Manage product inventory
   - Update order statuses
   - View sales analytics

5. **For Admins:**
   - Monitor overall system activity
   - Manage users
   - View comprehensive reports

---

## 🔐 Demo Credentials

### Admin Account
- **Username:** `admin`
- **Password:** `admin123`
- **Access:** Full system administration

### Vendor Accounts
1. **Maria's Store**
   - **Username:** `vendor_maria`
   - **Password:** `vendor123`
   - Products: Vegetables and Fruits

2. **Juan's Shop**
   - **Username:** `vendor_juan`
   - **Password:** `vendor123`
   - Products: Rice, Eggs, Bakery items

### Customer Accounts
1. **Anna Reyes**
   - **Username:** `customer_anna`
   - **Password:** `customer123`

2. **Pedro Garcia**
   - **Username:** `customer_pedro`
   - **Password:** `customer123`

3. **Linda Cruz**
   - **Username:** `customer_linda`
   - **Password:** `customer123`

**Note:** All passwords are hashed in the database using PHP's `password_hash()` function.

---

## 🔧 Technical Details

### Security Features
- ✅ Password hashing using `password_hash()` and `password_verify()`
- ✅ Prepared statements to prevent SQL injection
- ✅ Session-based authentication
- ✅ Role-based access control
- ✅ Input sanitization using `mysqli_real_escape_string()`
- ✅ Protected admin routes

### Database Design
- **Users Table:** Stores all user accounts (admin, vendor, customer)
- **Products Table:** Product information with vendor relationships
- **Orders Table:** Customer orders with status tracking
- **Order Items Table:** Individual items in each order
- **Cart Table:** Temporary shopping cart storage
- **Categories Table:** Product categorization

### Key Technologies
- **Frontend:** HTML5, CSS3, Bootstrap 5, JavaScript
- **Backend:** PHP 7.4+
- **Database:** MySQL with MySQLi extension
- **Icons:** Bootstrap Icons
- **Responsive:** Mobile-first design

---

## 🎨 Color Palette

- **Primary Green:** `#2E8B57` - Main brand color
- **Orange:** `#F39C12` - Call-to-action and highlights
- **Light Gray:** `#F2F3F4` - Background
- **White:** `#FFFFFF` - Cards and panels
- **Dark Gray:** `#2C3E50` - Text and footer

---

## 🐛 Troubleshooting

### Common Issues

**1. "Connection failed" error**
- ✅ Ensure MySQL service is running in XAMPP
- ✅ Check database credentials in `includes/dbconnect.php`
- ✅ Verify database exists: `kantokart_db`

**2. Blank/white page**
- ✅ Enable error reporting in PHP
- ✅ Check Apache error logs
- ✅ Ensure all required PHP extensions are enabled

**3. Login not working**
- ✅ Clear browser cookies/cache
- ✅ Check if database has sample users
- ✅ Verify passwords match demo credentials

**4. Images not showing**
- ✅ Check product photo URLs are valid
- ✅ Ensure internet connection for external images
- ✅ Verify image URLs in database

**5. CSS/styling issues**
- ✅ Clear browser cache
- ✅ Check Bootstrap CDN is accessible
- ✅ Verify CSS file path in header

### Enable PHP Error Reporting

Add to top of `index.php`:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

---

## 🚀 Future Enhancements

Potential features for expansion:

- [ ] Email notifications for orders
- [ ] Product reviews and ratings
- [ ] Advanced search with filters
- [ ] Wishlist functionality
- [ ] Multiple payment gateways
- [ ] Order tracking with map
- [ ] Vendor verification system
- [ ] Product image upload feature
- [ ] Sales analytics charts
- [ ] Mobile app version
- [ ] Social media integration
- [ ] Promotional codes/discounts
- [ ] Customer loyalty program
- [ ] Real-time chat support

---

## 📄 License

This project is created for educational purposes. Feel free to modify and use for your projects.

---

## 👨‍💻 Development Notes

### Adding New Products
1. Login as vendor
2. Navigate to "Add Product"
3. Fill in product details
4. Use image URLs from:
   - Unsplash: `https://images.unsplash.com/`
   - Placeholder: `https://via.placeholder.com/`

### Customizing Categories
Edit the `categories` table in the database or add via phpMyAdmin.

### Changing Site Colors
Edit CSS variables in `assets/css/style.css`:
```css
:root {
    --primary-green: #YOUR_COLOR;
    --primary-orange: #YOUR_COLOR;
}
```

---

## 📞 Support

For questions, issues, or suggestions:
- Create an issue on the project repository
- Contact: info@kantokart.ph
- Phone: +63 912 345 6789

---

## ✅ Testing Checklist

Before presenting:

- [ ] Database imported successfully
- [ ] All 3 roles can login
- [ ] Customer can browse and checkout
- [ ] Vendor can add/edit products
- [ ] Vendor can update order status
- [ ] Admin can view reports
- [ ] Admin can manage users
- [ ] Cart functionality works
- [ ] Search and filter work
- [ ] Responsive on mobile
- [ ] All pages load without errors

---

**Thank you for using KantoKart!** 🎉

*"Your Neighborhood Market — Fresh, Fast, and Local"*
