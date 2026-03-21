# KantoKart - Quick Start Guide

## ⚡ 5-Minute Setup

### Step 1: Start XAMPP
1. Open XAMPP Control Panel
2. Start **Apache** and **MySQL**

### Step 2: Import Database
1. Go to `http://localhost/phpmyadmin`
2. Click **Import** tab
3. Choose file: `kantokart/sql/kantokart.sql`
4. Click **Go**

### Step 3: Copy Files
- Extract `kantokart` folder to: `C:\xampp\htdocs\`

### Step 4: Access Application
- Open browser: `http://localhost/kantokart/`

## 🔑 Login Credentials

| Role | Username | Password |
|------|----------|----------|
| Admin | admin | admin123 |
| Vendor | vendor_maria | vendor123 |
| Customer | customer_anna | customer123 |

## ✅ Test Workflow

1. **Login as Customer** → Browse products → Add to cart → Checkout
2. **Login as Vendor** → Add new product → View orders → Update status
3. **Login as Admin** → View dashboard → Manage users → View reports

## 📁 Key Files

- **Homepage:** `index.php`
- **Catalog:** `catalog.php`
- **Database Config:** `includes/dbconnect.php`
- **Styles:** `assets/css/style.css`

## 🆘 Troubleshooting

**Database connection error?**
- Check MySQL is running in XAMPP
- Verify database `kantokart_db` exists

**Login not working?**
- Clear browser cache
- Use correct demo credentials above

**Page not found?**
- Ensure folder is at `htdocs/kantokart/`
- Check Apache is running

## 📱 Pages Available

### Public Pages
- `/` - Homepage
- `/catalog.php` - Product catalog
- `/login.php` - Login
- `/register.php` - Register

### Customer Pages
- `/cart/view_cart.php` - Shopping cart
- `/cart/checkout.php` - Checkout
- `/customer/orders.php` - Order history

### Vendor Pages
- `/vendor/dashboard.php` - Dashboard
- `/vendor/add_product.php` - Add product
- `/vendor/edit_product.php?id=X` - Edit product
- `/vendor/view_orders.php` - Manage orders

### Admin Pages
- `/admin/dashboard.php` - Admin dashboard
- `/admin/manage_users.php` - User management
- `/admin/reports.php` - Sales reports

## 🎯 Features to Demo

1. **Product Management** - Add, edit, delete products as vendor
2. **Shopping Flow** - Browse, cart, checkout as customer
3. **Order Tracking** - View and update order status
4. **User Management** - Activate/deactivate users as admin
5. **Reports** - View sales analytics and top products
6. **Responsive Design** - Test on mobile/tablet view

## 💡 Tips

- Use Chrome DevTools (F12) for mobile testing
- Check Network tab if images don't load
- Clear cache if CSS doesn't update
- Use phpMyAdmin to view/edit database directly

---

**Ready to present!** 🚀

For detailed documentation, see `README.md`
