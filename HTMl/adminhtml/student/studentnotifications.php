
<?php
require_once __DIR__ . "/../../../PHP/session.php";

// Only logged-in students can access this page
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "student") {
    header("Location: ../../loginsignup/Adminlogin.php");
    exit();
}

$studentName = $_SESSION["full_name"] ?? "Student";
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>All Notifications - Student Dashboard</title>

    <link rel="stylesheet" href="../../../css/Style.css" />
    <link rel="stylesheet" href="../../../css/studentnotifications.css" />

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    />

    <link rel="icon" href="../../../img/logo.png" type="image/x-icon" />
</head>

<body>

    <!-- Dashboard Navbar -->
    <header id="dashboard-navbar">
        <div class="container">
            <div class="dashboard-nav">

                <div class="nav-logo">
                    <a href="../../Homepage.php">
                        <img src="../../../img/logo.png" alt="SEMS Logo" />
                    </a>
                </div>

                <div class="dashboard-title">
                    <h2>Student Dashboard</h2>
                </div>

                <div class="menu-toggle">
                    <i class="fa-solid fa-bars"></i>
                </div>

                <div class="dashboard-profile">

                    <a href="./notifications.php" class="notification">
                        <i class="fa-solid fa-bell"></i>
                    </a>

                    <div class="profile-info">
                        <img src="../../../img/student-avatar.png" alt="Student" />

                        <span>
                            <?php echo htmlspecialchars($studentName); ?>
                        </span>

                        <i class="fa-solid fa-chevron-down"></i>
                    </div>

                </div>
            </div>
        </div>
    </header>

    <!-- Sidebar Overlay -->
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

            <section class="all-notifications">

                <!-- Page Header -->
                <div class="notifications-header">

                    <div>
                        <h2>All Notifications</h2>
                        <p>
                            Stay updated with your registrations,
                            events and host applications.
                        </p>
                    </div>

                    <a href="./notifications.php" class="back-button">
                        <i class="fa-solid fa-arrow-left"></i>
                        Back
                    </a>

                </div>

                <!-- Notification List -->
                <div class="all-notification-list">

                    <!-- Notification 1 -->
                    <div class="all-notification-card">

                        <div class="all-notification-icon blue">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>

                        <div class="all-notification-content">
                            <h4>Registration Confirmed</h4>

                            <p>
                                Your registration for AI Workshop 2026
                                has been successfully confirmed.
                            </p>

                            <span>
                                <i class="fa-regular fa-clock"></i>
                                2 hours ago
                            </span>
                        </div>

                        <span class="notification-dot"></span>

                    </div>

                    <!-- Notification 2 -->
                    <div class="all-notification-card">

                        <div class="all-notification-icon green">
                            <i class="fa-solid fa-calendar-plus"></i>
                        </div>

                        <div class="all-notification-content">
                            <h4>New Event Added</h4>

                            <p>
                                Web Development Bootcamp registrations
                                are now open. Check the Events page.
                            </p>

                            <span>
                                <i class="fa-regular fa-clock"></i>
                                Yesterday
                            </span>
                        </div>

                        <span class="notification-dot"></span>

                    </div>

                    <!-- Notification 3 -->
                    <div class="all-notification-card">

                        <div class="all-notification-icon orange">
                            <i class="fa-solid fa-award"></i>
                        </div>

                        <div class="all-notification-content">
                            <h4>Certificate Available</h4>

                            <p>
                                Your certificate for UI/UX Competition
                                is ready.
                            </p>

                            <span>
                                <i class="fa-regular fa-clock"></i>
                                2 days ago
                            </span>
                        </div>

                    </div>

                    <!-- Notification 4 -->
                    <div class="all-notification-card">

                        <div class="all-notification-icon purple">
                            <i class="fa-solid fa-user-check"></i>
                        </div>

                        <div class="all-notification-content">
                            <h4>Host Application Update</h4>

                            <p>
                                Your application to become a student
                                organizer has been received.
                            </p>

                            <span>
                                <i class="fa-regular fa-clock"></i>
                                3 days ago
                            </span>
                        </div>

                    </div>

                    <!-- Notification 5 -->
                    <div class="all-notification-card">

                        <div class="all-notification-icon red">
                            <i class="fa-solid fa-calendar-xmark"></i>
                        </div>

                        <div class="all-notification-content">
                            <h4>Event Schedule Updated</h4>

                            <p>
                                The schedule for the upcoming college
                                seminar has been updated.
                            </p>

                            <span>
                                <i class="fa-regular fa-clock"></i>
                                5 days ago
                            </span>
                        </div>

                    </div>

                </div>

            </section>

        </main>

    </div>

    <script src="../../../JS/dashboard.js"></script>

</body>
</html>
