# Navigation Path Fix - KantoKart

## Problem
Navigation links were broken when accessing pages from subfolders (cart/, vendor/, admin/, customer/).

## Solution Applied
Changed all navigation links from **relative paths** to **absolute paths** starting from `/kantokart/`.

## Changes Made

### 1. Header Navigation (`includes/header.php`)
**Before:** `href="index.php"` or `href="catalog.php"`
**After:** `href="/kantokart/"` or `href="/kantokart/catalog.php"`

All links now use absolute paths:
- Home: `/kantokart/`
- Shop: `/kantokart/catalog.php`
- Cart: `/kantokart/cart/view_cart.php`
- Login: `/kantokart/login.php`
- Vendor Dashboard: `/kantokart/vendor/dashboard.php`
- Admin Dashboard: `/kantokart/admin/dashboard.php`

### 2. CSS & JavaScript Paths
**Before:** `href="assets/css/style.css"` (relative)
**After:** `href="/kantokart/assets/css/style.css"` (absolute)

### 3. Footer Links
Updated all footer links to use absolute paths.

## How It Works

**Relative Path (OLD - BROKEN):**
```
Current: /kantokart/cart/view_cart.php
Click: href="index.php"
Goes to: /kantokart/cart/index.php ❌ (WRONG!)
```

**Absolute Path (NEW - FIXED):**
```
Current: /kantokart/cart/view_cart.php
Click: href="/kantokart/"
Goes to: /kantokart/ ✅ (CORRECT!)
```

## Important Note

All paths start with `/kantokart/` because:
- `/` = starts from server root
- `kantokart/` = your project folder name

**If you rename the folder**, you MUST update all paths in:
- `includes/header.php`
- `includes/footer.php`

For example, if you rename to `myproject`:
- Change `/kantokart/` to `/myproject/`

## Testing Checklist

✅ Navigate from homepage to cart - works
✅ Navigate from cart back to home - works
✅ Navigate from vendor pages to home - works
✅ Navigate from admin pages to catalog - works
✅ CSS styles load correctly everywhere
✅ JavaScript functions work everywhere

## Alternative Solution (For Different Folder Names)

If you want the code to work regardless of folder name, use PHP:

```php
<?php
$base_url = '/kantokart'; // Change this to your folder name
?>
<a href="<?php echo $base_url; ?>/">Home</a>
```

Or use this dynamic approach:

```php
<?php
// Auto-detect base URL
$base_url = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
?>
```

But for simplicity and performance, hardcoded absolute paths are best for this project.
