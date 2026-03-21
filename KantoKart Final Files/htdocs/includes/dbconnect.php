<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

define('DB_HOST', 'sql112.infinityfree.com');        // ✅ correct host from MySQL Databases
define('DB_USER', 'if0_41236737');           // ✅ from same page
define('DB_PASS', 'Garms0909091');      // ✅ the password you set
define('DB_NAME', 'if0_41236737_kantokart'); // ✅ from same page

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
mysqli_query($conn, "SET time_zone = '+08:00'");
?>