# 🌐 KantoKart - InfinityFree Hosting Deployment Guide

## 📋 Before You Start

**What You Need:**
- ✅ InfinityFree account (sign up at infinityfree.net)
- ✅ FTP client (FileZilla recommended - download from filezilla-project.org)
- ✅ Your InfinityFree credentials (from welcome email)

---

## 🚀 Step-by-Step Deployment

### **Step 1: Create Account on InfinityFree**

1. Go to **https://infinityfree.net**
2. Click **Sign Up**
3. Create your account
4. Choose a subdomain: `yoursitename.infinityfreeapp.com`
5. Wait for account activation (usually instant)

---

### **Step 2: Get Your Database Credentials**

1. **Log in** to InfinityFree Control Panel
2. Click **MySQL Databases**
3. Click **Create Database**
4. Note down these details:
   ```
   MySQL Hostname: sql000.infinityfree.com (or similar)
   Database Name: ifXXXX_kantokart
   Database Username: ifXXXX_username  
   Database Password: (your password)
   ```

---

### **Step 3: Configure Database Connection**

1. Open `includes/dbconnect.php` in a text editor
2. Update these lines with YOUR credentials:
   ```php
   define('DB_HOST', 'sql000.infinityfree.com'); // Your MySQL hostname
   define('DB_NAME', 'ifXXXX_kantokart');        // Your database name
   define('DB_USER', 'ifXXXX_username');         // Your database username
   define('DB_PASS', 'your_password_here');      // Your database password
   ```
3. Save the file

---

### **Step 4: Upload Files via FTP**

#### **Using FileZilla:**

1. **Open FileZilla**

2. **Enter FTP Credentials** (found in InfinityFree Control Panel > FTP Details):
   ```
   Host: ftpupload.net (or your FTP hostname)
   Username: if_XXXXXXX
   Password: (your FTP password)
   Port: 21
   ```

3. **Click "Quickconnect"**

4. **Navigate to `/htdocs`** folder on the remote server (right side)

5. **Upload ALL KantoKart files** to `/htdocs`:
   - Drag and drop all files from local (left side) to remote (right side)
   - Wait for upload to complete (may take 5-10 minutes)

#### **Folder Structure on Server:**
```
/htdocs/
├── admin/
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
├── cart/
├── customer/
├── includes/
│   ├── dbconnect.php (IMPORTANT!)
│   ├── config.php
│   ├── header.php
│   └── footer.php
├── sql/
├── vendor/
├── index.php
├── login.php
├── register.php
├── catalog.php
└── ...
```

---

### **Step 5: Import Database**

#### **Method 1: Using phpMyAdmin (Recommended)**

1. Go to InfinityFree Control Panel
2. Click **phpMyAdmin**
3. Click your database name (e.g., `ifXXXX_kantokart`)
4. Click **Import** tab
5. Click **Choose File**
6. Select `sql/kantokart.sql` from your computer
7. Scroll down and click **Go**
8. Wait for success message

#### **Method 2: Using SQL Query**

1. Open `sql/kantokart.sql` in text editor
2. Copy ALL the SQL code
3. In phpMyAdmin, click **SQL** tab
4. Paste the code
5. Click **Go**

---

### **Step 6: Test Your Website**

1. Visit: `http://yoursitename.infinityfreeapp.com`
2. You should see the KantoKart homepage!

**Test these features:**
- ✅ Homepage loads
- ✅ Can browse catalog
- ✅ Can register new account
- ✅ Can login with:
   - Username: `admin`
   - Password: `Admin@123`
- ✅ Can add products to cart
- ✅ Categories display with images

---

## 🔧 Troubleshooting

### **Problem: "Database Connection Error"**

**Solution:**
1. Double-check database credentials in `includes/dbconnect.php`
2. Make sure you created the database in InfinityFree control panel
3. Verify hostname is correct (usually `sql000.infinityfree.com` or similar)
4. Wait 5-10 minutes after creating database (propagation time)

---

### **Problem: "404 Not Found" or "Page Not Found"**

**Solution:**
1. Make sure ALL files are uploaded to `/htdocs` folder (not `/htdocs/kantokart`)
2. Check that `index.php` is in the root of `/htdocs`
3. Try accessing: `http://yoursitename.infinityfreeapp.com/index.php`

---

### **Problem: "CSS/Images Not Loading"**

**Solution:**
1. Make sure `assets` folder is uploaded completely
2. Check folder structure matches the guide above
3. Wait 5 minutes (CDN caching)
4. Hard refresh browser: `Ctrl + Shift + R`

---

### **Problem: "Links Don't Work" / "Redirects to Wrong Page"**

**Solution:**
1. This is already fixed! All paths are now dynamic
2. If issue persists, check `includes/config.php` is uploaded
3. Clear browser cache

---

### **Problem: "Can't Upload Files via FTP"**

**Solution:**
1. Check FTP credentials are correct
2. Try passive mode: FileZilla > Edit > Settings > Connection > FTP > Use Passive Mode
3. Try different port (21 or 22)
4. Wait 24 hours if account is brand new

---

### **Problem: "SQL Import Fails"**

**Solution:**
1. Database might be too small - InfinityFree free tier has 400MB limit
2. Try importing in chunks:
   - Import table structures first
   - Then import data separately
3. Check for error messages in phpMyAdmin

---

## 🎯 Default Login Credentials

After importing database, use these to login:

**Admin Account:**
```
Username: admin
Password: Admin@123
```

**Test Vendor:** (Register a new vendor account)
**Test Customer:** (Register a new customer account)

⚠️ **IMPORTANT:** Change the admin password immediately after first login!

---

## 📁 Important Files to Configure

1. **includes/dbconnect.php** - Database credentials (MUST configure)
2. **includes/config.php** - Site settings (optional)

---

## 🔐 Security Checklist

After deployment:

- [ ] Change admin password
- [ ] Update admin email in `includes/config.php`
- [ ] Test vendor registration and approval
- [ ] Test customer checkout flow
- [ ] Verify password strength requirements work
- [ ] Check that show/hide password works
- [ ] Test all forms for validation

---

## 💡 InfinityFree Limitations (Free Tier)

**What Works:**
- ✅ PHP 7.4/8.x
- ✅ MySQL databases
- ✅ 5GB storage
- ✅ Unlimited bandwidth
- ✅ Free SSL certificate

**Limitations:**
- ⚠️ Daily hit limit (~50,000)
- ⚠️ Account may suspend after 30 days inactivity
- ⚠️ Email sending limited
- ⚠️ CPU/RAM limits (can cause timeouts)

---

## 🚀 Going Live Checklist

- [ ] Database configured
- [ ] All files uploaded
- [ ] SQL imported
- [ ] Homepage loads
- [ ] Login works
- [ ] Registration works
- [ ] Vendor dashboard accessible
- [ ] Admin panel accessible
- [ ] Products display
- [ ] Cart works
- [ ] Checkout works

---

## 📞 Support

**InfinityFree Support:**
- Forum: https://forum.infinityfree.net

**KantoKart Issues:**
- Check browser console (F12) for JavaScript errors
- Check PHP error logs in Control Panel
- Review this guide step-by-step

---

## 🎉 Success!

If you see the KantoKart homepage and can login, **congratulations!** Your site is now live! 

**Your Site:** http://yoursitename.infinityfreeapp.com

Share it with friends, test all features, and enjoy your online marketplace! 🛒

---

**Last Updated:** 2024
**Version:** 1.0 (InfinityFree Optimized)
