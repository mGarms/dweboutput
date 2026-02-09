<?php
session_start();

// Destroy all session data
session_unset();
session_destroy();

// Redirect to homepage
header("Location: index.php?success=Successfully logged out");
exit();
?>