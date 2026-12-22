
<?php
require_once __DIR__ . "/../../../PHP/session.php";
require_once __DIR__ . "/../../../PHP/config/database.php";

// Only logged-in students can access this page
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "student") {
    header("Location: ../../loginsignup/Adminlogin.php");
    exit();
}

// Get student information from database
$user_id = $_SESSION["user_id"];

$sql = "SELECT full_name, student_id, email, phone, department, semester
        FROM users
        WHERE id = ? AND role = 'student'
        LIMIT 1";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$student = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$student) {
    session_unset();
    session_destroy();
    header("Location: ../../loginsignup/Adminlogin.php");
    exit();
}

// Count registered events (will be connected when registration table is created)
$registered_events = 0;
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <link rel="stylesheet" href="../../../css/Style.css" />

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    />

    <link rel="icon" href="../../../img/logo.png" type="image/x-icon" />

    <title>Student Profile</title>
</head>

<body>

    <!-- Dashboard Navbar -->
    <header id="dashboard-navbar">
        <div class="container">
            <div class="dashboard-nav">

                <!-- Logo -->
                <div class="nav-logo">
                    <a href="../../Homepage.php">
                        <img src="../../../img/logo.png" alt="SEMS Logo" />
                    </a>
                </div>

                <!-- Title -->
                <div class="dashboard-title">
                    <h2>Student Dashboard</h2>
                </div>

                <!-- Hamburger -->
                <div class="menu-toggle">
                    <i class="fa-solid fa-bars"></i>
                </div>

                <!-- Right Side -->
                <div class="dashboard-profile">

                    <a href="./notifications.php" class="notification">
                        <i class="fa-solid fa-bell"></i>
                    </a>

                    <div class="profile-info">
                        <img src="../../../img/student-avatar.png" alt="Student" />

                        <span>
                            <?php echo htmlspecialchars($student["full_name"]); ?>
                        </span>

                        <i class="fa-solid fa-chevron-down"></i>
                    </div>

                </div>
            </div>
        </div>
    </header>

    <!-- Sidebar -->
    <div class="sidebar-overlay"></div>

    <div class="dashboard-container">

        <!-- Sidebar -->
        <aside class="sidebar">
            <ul>

                <li>
                    <a href="../studentdashboard.php">
                        <i class="fa-solid fa-house"></i>
                        Dashboard
                    </a>
                </li>

                <li>
                    <a href="./studentevent.php">
                        <i class="fa-solid fa-calendar-days"></i>
                        Events
                    </a>
                </li>

                <li>
                    <a href="./registrations.php">
                        <i class="fa-solid fa-bookmark"></i>
                        My Registrations
                    </a>
                </li>

                <li>
                    <a href="./notifications.php">
                        <i class="fa-solid fa-bell"></i>
                        Notifications
                    </a>
                </li>

                <li>
                    <a href="./eventhistory.php">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                        Event History
                    </a>
                </li>

                <li class="active">
                    <a href="./profile.php">
                        <i class="fa-solid fa-user"></i>
                        Profile
                    </a>
                </li>

                <li class="logout">
                    <a href="../../../PHP/logout.php">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        Logout
                    </a>
                </li>

            </ul>
        </aside>

        <!-- Main Content -->
        <main class="dashboard-content">

            <!-- Student Profile -->
            <section class="student-profile">

                <div class="section-header">
                    <h2>Student Profile</h2>
                </div>

                <div class="profile-card">

                    <div class="profile-left">

                        <img src="../../../img/student-avatar.png" alt="Student" />

                        <h3>
                            <?php echo htmlspecialchars($student["full_name"]); ?>
                        </h3>

                        <p>
                            <?php echo htmlspecialchars($student["department"]); ?>
                            <?php echo htmlspecialchars($student["semester"]); ?>
                        </p>

                        <button class="primary-btn" type="button">
                            Edit Profile
                        </button>

                    </div>

                    <div class="profile-right">

                        <div class="profile-info">

                            <div class="info-box">
                                <label>Student ID</label>
                                <span>
                                    <?php echo htmlspecialchars($student["student_id"]); ?>
                                </span>
                            </div>

                            <div class="info-box">
                                <label>Email</label>
                                <span>
                                    <?php echo htmlspecialchars($student["email"]); ?>
                                </span>
                            </div>

                            <div class="info-box">
                                <label>Phone</label>
                                <span>
                                    <?php echo htmlspecialchars($student["phone"]); ?>
                                </span>
                            </div>

                            <div class="info-box">
                                <label>Department</label>
                                <span>
                                    <?php echo htmlspecialchars($student["department"]); ?>
                                </span>
                            </div>

                            <div class="info-box">
                                <label>Semester</label>
                                <span>
                                    <?php echo htmlspecialchars($student["semester"]); ?>
                                </span>
                            </div>

                            <div class="info-box">
                                <label>Registered Events</label>
                                <span>
                                    <?php echo $registered_events; ?> Events
                                </span>
                            </div>

                        </div>
                    </div>

                </div>
            </section>

        </main>
    </div>

    <!-- Dashboard JavaScript -->
    <script src="../../../JS/dashboard.js"></script>

</body>
</html>
