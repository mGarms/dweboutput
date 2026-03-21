<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KantoKart Password Hash Generator</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; }
        .hash-result { background: #f0f0f0; padding: 15px; border-radius: 5px; margin: 10px 0; word-break: break-all; }
        .copy-btn { background: #2E8B57; color: white; border: none; padding: 10px 20px; cursor: pointer; border-radius: 5px; }
        .copy-btn:hover { background: #1A5C38; }
        h1 { color: #2E8B57; }
        .info { background: #E8F8F5; padding: 15px; border-left: 4px solid #2E8B57; margin: 20px 0; }
    </style>
</head>
<body>
    <h1>🛒 KantoKart Password Hash Generator</h1>
    
    <div class="info">
        <strong>Note:</strong> Copy these hashes and update your database manually, or use the SQL update queries below.
    </div>

    <?php
    // Generate hashes for demo accounts
    $accounts = [
        ['username' => 'admin', 'password' => 'admin123', 'role' => 'admin'],
        ['username' => 'vendor_demo', 'password' => 'vendor123', 'role' => 'vendor'],
        ['username' => 'customer_demo', 'password' => 'customer123', 'role' => 'customer'],
    ];
    
    echo "<h2>Generated Password Hashes:</h2>";
    
    foreach ($accounts as $account) {
        $hash = password_hash($account['password'], PASSWORD_DEFAULT);
        
        echo "<div style='margin: 20px 0; padding: 15px; border: 1px solid #ddd; border-radius: 8px;'>";
        echo "<h3>👤 " . htmlspecialchars($account['username']) . " (" . $account['role'] . ")</h3>";
        echo "<p><strong>Password:</strong> <code>" . htmlspecialchars($account['password']) . "</code></p>";
        echo "<div class='hash-result'><strong>Hash:</strong><br>" . htmlspecialchars($hash) . "</div>";
        
        echo "<h4>SQL Update Query:</h4>";
        echo "<textarea style='width: 100%; height: 80px; font-family: monospace; padding: 10px;'>";
        echo "UPDATE users SET password = '" . $hash . "' WHERE username = '" . $account['username'] . "';";
        echo "</textarea>";
        
        echo "</div>";
    }
    
    // Test the existing hash
    echo "<hr style='margin: 30px 0;'>";
    echo "<h2>Testing Existing Hash:</h2>";
    $existing_hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
    
    echo "<div style='background: #FFF3CD; padding: 15px; border-radius: 5px;'>";
    echo "<p><strong>Existing hash in SQL:</strong></p>";
    echo "<code style='word-break: break-all;'>" . $existing_hash . "</code>";
    echo "<br><br>";
    
    $test_passwords = ['admin123', 'password', 'admin', 'vendor123', 'customer123'];
    echo "<p><strong>Testing with different passwords:</strong></p>";
    foreach ($test_passwords as $test_pass) {
        $result = password_verify($test_pass, $existing_hash);
        $icon = $result ? '✅' : '❌';
        $color = $result ? 'green' : 'red';
        echo "<div style='color: $color;'>$icon Password '$test_pass': " . ($result ? 'MATCH' : 'NO MATCH') . "</div>";
    }
    echo "</div>";
    ?>
    
    <hr style="margin: 30px 0;">
    
    <h2>🔧 Quick Fix SQL (Copy and run in phpMyAdmin):</h2>
    <textarea style="width: 100%; height: 200px; font-family: monospace; padding: 10px;">
-- Run this in phpMyAdmin SQL tab to fix all demo account passwords

-- Update admin password to 'admin123'
UPDATE users SET password = '<?php echo password_hash('admin123', PASSWORD_DEFAULT); ?>' 
WHERE username = 'admin';

-- If you have demo vendor account
INSERT IGNORE INTO users (username, password, role, email, full_name, status) VALUES
('vendor_demo', '<?php echo password_hash('vendor123', PASSWORD_DEFAULT); ?>', 'vendor', 'vendor@demo.com', 'Demo Vendor', 'active');

-- If you have demo customer account  
INSERT IGNORE INTO users (username, password, role, email, full_name, status) VALUES
('customer_demo', '<?php echo password_hash('customer123', PASSWORD_DEFAULT); ?>', 'customer', 'customer@demo.com', 'Demo Customer', 'active');
    </textarea>
    
    <div class="info" style="margin-top: 20px;">
        <strong>Instructions:</strong>
        <ol>
            <li>Copy one of the UPDATE queries above</li>
            <li>Go to phpMyAdmin</li>
            <li>Select kantokart_db database</li>
            <li>Click SQL tab</li>
            <li>Paste and execute the query</li>
            <li>Try logging in with the credentials</li>
        </ol>
    </div>
</body>
</html>
