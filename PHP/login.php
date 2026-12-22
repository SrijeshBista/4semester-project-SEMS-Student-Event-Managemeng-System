
<?php
// Start session using the shared session configuration
require_once __DIR__ . "/session.php";

require_once __DIR__ . "/config/database.php";

// Make sure the form was submitted
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../html/loginsignup/Adminlogin.php");
    exit();
}

// Get login details
$login_input = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";

// Check empty fields
if ($login_input === "" || $password === "") {
    header("Location: ../html/loginsignup/Adminlogin.php?error=invalid");
    exit();
}

// Find user using email or Student ID
$sql = "SELECT id, full_name, email, password, role, status
        FROM users
        WHERE email = ? OR student_id = ?
        LIMIT 1";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "ss", $login_input, $login_input);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

// Verify password
if ($user && password_verify($password, $user["password"])) {

    // Check account status
    if ($user["status"] !== "active") {
        mysqli_stmt_close($stmt);
        header("Location: ../html/loginsignup/Adminlogin.php?error=inactive");
        exit();
    }

    // Regenerate session ID for security
    session_regenerate_id(true);

    $_SESSION["user_id"] = $user["id"];
    $_SESSION["full_name"] = $user["full_name"];
    $_SESSION["email"] = $user["email"];
    $_SESSION["role"] = $user["role"];

    mysqli_stmt_close($stmt);

    // Return to homepage
    header("Location: ../html/Homepage.php");
    exit();

} else {
    mysqli_stmt_close($stmt);
    header("Location: ../html/loginsignup/Adminlogin.php?error=invalid");
    exit();
}
?>
