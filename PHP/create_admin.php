
<?php
require_once __DIR__ . "/config/database.php";

$full_name = "SEMS Administrator";
$student_id = "ADMIN001";
$email = "admin@sems.com";
$phone = "9800000000";
$department = "Administration";
$semester = "N/A";
$password = "Admin@12345";

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users
(full_name, student_id, email, phone, department, semester, password, role, status)
VALUES (?, ?, ?, ?, ?, ?, ?, 'admin', 'active')";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "sssssss",
    $full_name,
    $student_id,
    $email,
    $phone,
    $department,
    $semester,
    $hashed_password
);

if (mysqli_stmt_execute($stmt)) {
    echo "Admin account created successfully!";
} else {
    echo "Error: " . mysqli_stmt_error($stmt);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
