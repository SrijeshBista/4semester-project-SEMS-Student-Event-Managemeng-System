
<?php
require_once __DIR__ . "/session.php";

// Check whether the user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: ../html/loginsignup/Adminlogin.php");
    exit();
}

// Get the logged-in user's role
$role = $_SESSION["role"];

// Redirect according to role
switch ($role) {

    case "student":
        header("Location: ../html/adminhtml/studentdashboard.php");
        exit();

    case "host":
        header("Location: ../html/adminhtml/hostdashbord.html");
        exit();

    case "admin":
        header("Location: ../html/adminhtml/admindashboard.html");
        exit();

    default:
        session_unset();
        session_destroy();

        header("Location: ../html/loginsignup/Adminlogin.php?error=invalid");
        exit();
}
?>
