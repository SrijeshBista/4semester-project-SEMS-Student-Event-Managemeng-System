
<?php
require_once __DIR__ . "/../../../PHP/session.php";

// Only logged-in students can access this page
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "student") {
    header("Location: ../../loginsignup/Adminlogin.php");
    exit();
}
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

    <title>Student Dashboard - Notifications</title>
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
                            <?php echo htmlspecialchars($_SESSION["full_name"]); ?>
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

                <li class="active">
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

                
                <li>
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

            <section class="notifications-section">

                <div class="section-header">
                    <h2>Recent Notifications</h2>

                    <a href="./studentnotifications.php">
                        View All
                    </a>
                </div>

                <div class="notification-list">

                    <!-- Notification 1 -->
                    <div class="notification-card">

                        <div class="notification-icon blue">
                            <i class="fa-solid fa-bell"></i>
                        </div>

                        <div class="notification-content">
                            <h4>Registration Confirmed</h4>

                            <p>
                                You have successfully registered for AI Workshop 2026.
                            </p>

                            <span>2 hours ago</span>
                        </div>

                    </div>

                    <!-- Notification 2 -->
                    <div class="notification-card">

                        <div class="notification-icon green">
                            <i class="fa-solid fa-calendar-plus"></i>
                        </div>

                        <div class="notification-content">
                            <h4>New Event Added</h4>

                            <p>
                                Web Development Bootcamp registrations are now open.
                            </p>

                            <span>Yesterday</span>
                        </div>

                    </div>

                    <!-- Notification 3 -->
                    <div class="notification-card">

                        <div class="notification-icon orange">
                            <i class="fa-solid fa-award"></i>
                        </div>

                        <div class="notification-content">
                            <h4>Certificate Available</h4>

                            <p>
                                Your certificate for UI/UX Competition is ready.
                            </p>

                            <span>2 days ago</span>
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
