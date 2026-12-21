
<?php
require_once __DIR__ . "/../../PHP/config/database.php";

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Check whether all required fields were submitted
    $requiredFields = [
        "full_name",
        "student_id",
        "email",
        "phone",
        "department",
        "semester",
        "password",
        "confirm_password"
    ];

    $allFieldsPresent = true;

    foreach ($requiredFields as $field) {
        if (!isset($_POST[$field]) || !is_string($_POST[$field])) {
            $allFieldsPresent = false;
            break;
        }
    }

    if (!$allFieldsPresent) {

        $message = "Please fill in all signup fields.";
        $messageType = "error";

    } else {

        $full_name = trim($_POST["full_name"]);
        $student_id = trim($_POST["student_id"]);
        $email = trim($_POST["email"]);
        $phone = trim($_POST["phone"]);
        $department = trim($_POST["department"]);
        $semester = trim($_POST["semester"]);
        $password = $_POST["password"];
        $confirm_password = $_POST["confirm_password"];

        // Check empty fields
        if (
            $full_name === "" ||
            $student_id === "" ||
            $email === "" ||
            $phone === "" ||
            $department === "" ||
            $semester === "" ||
            $password === "" ||
            $confirm_password === ""
        ) {

            $message = "All fields are required.";
            $messageType = "error";

        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

            $message = "Please enter a valid email address.";
            $messageType = "error";

        } elseif ($password !== $confirm_password) {

            $message = "Passwords do not match!";
            $messageType = "error";

        } elseif (strlen($password) < 8) {

            $message = "Password must contain at least 8 characters.";
            $messageType = "error";

        } else {

            // Check whether email or student ID already exists
            $check = mysqli_prepare(
                $conn,
                "SELECT id FROM users WHERE email = ? OR student_id = ?"
            );

            mysqli_stmt_bind_param($check, "ss", $email, $student_id);
            mysqli_stmt_execute($check);
            mysqli_stmt_store_result($check);

            if (mysqli_stmt_num_rows($check) > 0) {

                $message = "Email or Student ID already registered!";
                $messageType = "error";

            } else {

                // Securely hash the password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                // Insert student account into database
                $sql = "INSERT INTO users
                (full_name, student_id, email, phone, department,
                semester, password, role, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, 'student', 'active')";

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

                    $message = "Account created successfully! You can now login.";
                    $messageType = "success";

                } else {

                    $message = "Something went wrong. Please try again.";
                    $messageType = "error";
                }

                mysqli_stmt_close($stmt);
            }

            mysqli_stmt_close($check);
        }
    }
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create Student Account</title>

    <link rel="stylesheet" href="../../css/Style.css">
    <link rel="icon" href="../../img/logo.png" type="image/x-icon">

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >
</head>

<body>

    <a href="Adminlogin.html" class="back-home">
        <i class="fa-solid fa-arrow-left"></i>
        Back to Home
    </a>

    <section id="signup">

        <div class="container">

            <div class="signup-main">

                <div class="signup-left">
                    <img
                        src="../../img/login-illustration.jpg"
                        alt="Signup Illustration"
                    >
                </div>

                <div class="signup-right">

                    <h2>Create Student Account</h2>

                    <p>
                        Join SEMS and start participating in exciting college events.
                    </p>

                    <?php if ($message !== ""): ?>

                        <p style="color: <?= $messageType === 'success' ? 'green' : 'red' ?>;">
                            <?= htmlspecialchars($message) ?>
                        </p>

                    <?php endif; ?>

                    <form method="POST" action="">

                        <input
                            type="text"
                            name="full_name"
                            placeholder="Full Name"
                            required
                        >

                        <input
                            type="text"
                            name="student_id"
                            placeholder="Student ID"
                            required
                        >

                        <input
                            type="email"
                            name="email"
                            placeholder="College Email"
                            required
                        >

                        <input
                            type="tel"
                            name="phone"
                            placeholder="Phone Number"
                            required
                        >

                        <select name="department" required>
                            <option value="">Select Department</option>
                            <option value="BCA">BCA</option>
                            <option value="BBS">BBS</option>
                            <option value="BIM">BIM</option>
                            <option value="BIT">BIT</option>
                        </select>

                        <select name="semester" required>
                            <option value="">Select Semester</option>
                            <option value="1st Semester">1st Semester</option>
                            <option value="2nd Semester">2nd Semester</option>
                            <option value="3rd Semester">3rd Semester</option>
                            <option value="4th Semester">4th Semester</option>
                            <option value="5th Semester">5th Semester</option>
                            <option value="6th Semester">6th Semester</option>
                            <option value="7th Semester">7th Semester</option>
                            <option value="8th Semester">8th Semester</option>
                        </select>

                        <input
                            type="password"
                            name="password"
                            placeholder="Password (minimum 8 characters)"
                            minlength="8"
                            required
                        >

                        <input
                            type="password"
                            name="confirm_password"
                            placeholder="Confirm Password"
                            required
                        >

                        <button type="submit">Create Account</button>

                        <div class="login-link">
                            Already have an account?
                            <a href="Adminlogin.php">Login Here</a>
                        </div>

                    </form>

                </div>

            </div>

        </div>

    </section>

</body>
</html>
