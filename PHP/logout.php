
<?php
require_once __DIR__ . "/session.php";

// Clear session data
$_SESSION = [];

// Destroy the session
session_destroy();

// Prevent caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

// Return to login
header("Location: ../html/loginsignup/Adminlogin.php");
exit();
?>
