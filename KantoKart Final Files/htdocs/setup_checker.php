<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KantoKart Setup Checker</title>
    <style>
        body { font-family: Arial; background: linear-gradient(135deg, #2E8B57, #1A5C38); padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 10px 40px rgba(0,0,0,0.2); }
        h1 { color: #2E8B57; text-align: center; }
        .check { padding: 15px; margin: 10px 0; border-radius: 8px; border-left: 5px solid #ddd; }
        .pass { background: #d4edda; border-color: #28a745; color: #155724; }
        .fail { background: #f8d7da; border-color: #dc3545; color: #721c24; }
        .warning { background: #fff3cd; border-color: #ffc107; color: #856404; }
        .icon { font-size: 1.5rem; margin-right: 10px; }
        .info { background: #d1ecf1; padding: 15px; border-radius: 8px; margin: 20px 0; }
        pre { background: #f8f9fa; padding: 10px; border-radius: 5px; overflow-x: auto; }
        .delete-note { background: #ff6b6b; color: white; padding: 20px; border-radius: 8px; margin: 20px 0; text-align: center; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🛒 KantoKart Setup Checker</h1>
        <p style="text-align: center; color: #666;">Verify your InfinityFree installation</p>
        
        <hr>
        
        <?php
        error_reporting(E_ALL);
        ini_set('display_errors', 1);
        
        $checks = [];
        $critical_fail = false;
        
        // Check 1: Database connection file exists
        if (file_exists('includes/dbconnect.php')) {
            $checks[] = ['pass', 'Database connection file exists'];
            
            // Check if configured
            $content = file_get_contents('includes/dbconnect.php');
            if (strpos($content, 'ifXXXX') !== false || strpos($content, 'your_password_here') !== false) {
                $checks[] = ['fail', 'Database credentials NOT configured yet'];
                $critical_fail = true;
            } else {
                $checks[] = ['pass', 'Database credentials appear to be configured'];
            }
        } else {
            $checks[] = ['fail', 'Database connection file missing!'];
            $critical_fail = true;
        }
        
        // Check 2: Try database connection
        if (!$critical_fail) {
            include 'includes/dbconnect.php';
            if ($conn) {
                $checks[] = ['pass', 'Database connection successful! ✓'];
                
                // Check tables
                $tables = ['users', 'products', 'categories', 'orders', 'order_items', 'cart'];
                $missing = [];
                foreach ($tables as $table) {
                    $result = @mysqli_query($conn, "SELECT 1 FROM $table LIMIT 1");
                    if (!$result) {
                        $missing[] = $table;
                    }
                }
                
                if (empty($missing)) {
                    $checks[] = ['pass', 'All database tables exist'];
                } else {
                    $checks[] = ['fail', 'Missing tables: ' . implode(', ', $missing) . '. Import SQL file!'];
                }
            } else {
                $checks[] = ['fail', 'Database connection failed!'];
            }
        }
        
        // Check 3: Required folders
        $folders = ['assets', 'assets/css', 'assets/js', 'includes', 'admin', 'vendor', 'cart', 'customer'];
        $missing_folders = [];
        foreach ($folders as $folder) {
            if (!is_dir($folder)) {
                $missing_folders[] = $folder;
            }
        }
        
        if (empty($missing_folders)) {
            $checks[] = ['pass', 'All required folders exist'];
        } else {
            $checks[] = ['fail', 'Missing folders: ' . implode(', ', $missing_folders)];
        }
        
        // Check 4: Required files
        $files = ['index.php', 'login.php', 'register.php', 'catalog.php', 'includes/header.php', 'includes/footer.php'];
        $missing_files = [];
        foreach ($files as $file) {
            if (!file_exists($file)) {
                $missing_files[] = $file;
            }
        }
        
        if (empty($missing_files)) {
            $checks[] = ['pass', 'All core files exist'];
        } else {
            $checks[] = ['fail', 'Missing files: ' . implode(', ', $missing_files)];
        }
        
        // Check 5: PHP version
        $php_version = phpversion();
        if (version_compare($php_version, '7.4', '>=')) {
            $checks[] = ['pass', 'PHP version: ' . $php_version . ' (Good!)'];
        } else {
            $checks[] = ['warning', 'PHP version: ' . $php_version . ' (Consider upgrading)'];
        }
        
        // Check 6: Required PHP extensions
        $required_extensions = ['mysqli', 'session', 'json'];
        $missing_extensions = [];
        foreach ($required_extensions as $ext) {
            if (!extension_loaded($ext)) {
                $missing_extensions[] = $ext;
            }
        }
        
        if (empty($missing_extensions)) {
            $checks[] = ['pass', 'All required PHP extensions loaded'];
        } else {
            $checks[] = ['fail', 'Missing PHP extensions: ' . implode(', ', $missing_extensions)];
        }
        
        // Display checks
        foreach ($checks as $check) {
            echo '<div class="check ' . $check[0] . '">';
            echo '<span class="icon">';
            if ($check[0] === 'pass') echo '✅';
            elseif ($check[0] === 'fail') echo '❌';
            else echo '⚠️';
            echo '</span>';
            echo $check[1];
            echo '</div>';
        }
        ?>
        
        <div class="info">
            <strong>📍 Current Location:</strong><br>
            <code><?php echo 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?></code>
        </div>
        
        <?php if ($critical_fail): ?>
        <div class="info" style="background: #f8d7da; border-left: 5px solid #dc3545;">
            <strong>🔧 Next Steps:</strong>
            <ol>
                <li>Edit <code>includes/dbconnect.php</code></li>
                <li>Add your InfinityFree database credentials</li>
                <li>Import <code>sql/kantokart.sql</code> via phpMyAdmin</li>
                <li>Refresh this page</li>
            </ol>
        </div>
        <?php else: ?>
        <div class="info" style="background: #d4edda; border-left: 5px solid #28a745;">
            <strong>🎉 Setup looks good!</strong><br>
            Visit your homepage: <a href="index.php">Go to KantoKart</a>
        </div>
        <?php endif; ?>
        
        <div class="delete-note">
            ⚠️ DELETE THIS FILE AFTER SETUP IS COMPLETE!<br>
            <small>File: setup_checker.php</small>
        </div>
        
        <hr>
        <p style="text-align: center; color: #999; font-size: 0.9rem;">
            KantoKart v1.0 | InfinityFree Optimized
        </p>
    </div>
</body>
</html>
