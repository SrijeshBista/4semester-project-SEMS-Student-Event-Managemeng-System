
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

    <link rel="stylesheet" href="../../../css/Style.css" />
    

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    />

    <link rel="icon" href="../../../img/logo.png" type="image/x-icon" />

    <title>Student Dashboard - Event History</title>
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

                <li>
                    <a href="./notifications.php">
                        <i class="fa-solid fa-bell"></i>
                        Notifications
                    </a>
                </li>

                <li class="active">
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

            <section class="history-section">

                <!-- Page Heading -->
                <div class="history-header">
                    <div>
                        <h2>My Event History</h2>
                        <p>
                            Track the events you have organized
                            throughout your college journey.
                        </p>
                    </div>
                </div>

                <!-- Statistics -->
                <div class="history-stats">

                    <div class="history-stat-card">
                        <div class="history-stat-icon completed-icon">
                            <i class="fa-solid fa-calendar-check"></i>
                        </div>

                        <div>
                            <h3>0</h3>
                            <p>Completed Events</p>
                        </div>
                    </div>

                    <div class="history-stat-card">
                        <div class="history-stat-icon upcoming-icon">
                            <i class="fa-solid fa-calendar-day"></i>
                        </div>

                        <div>
                            <h3>0</h3>
                            <p>Upcoming Events</p>
                        </div>
                    </div>

                </div>

                <!-- Organized Events -->
                <div class="history-content">

                    <div class="history-title">
                        <div>
                            <h3>My Organized Events</h3>
                            <p>
                                Events where you are an approved student organizer.
                            </p>
                        </div>
                    </div>

                    <!-- Empty State -->
                    <div class="empty-history">

                        <div class="empty-history-icon">
                            <i class="fa-solid fa-calendar-xmark"></i>
                        </div>

                        <h3>You haven't hosted any event yet.</h3>

                        <p>
                            Once you become an approved student organizer
                            and organize an event, your event history
                            will appear here.
                        </p>

                        <a href="../../loginsignup/Becomehost.php"
                           class="history-button">
                            <i class="fa-solid fa-plus"></i>
                            Become a Host
                        </a>

                    </div>

                </div>

            </section>

        </main>

    </div>

    <!-- Dashboard JavaScript -->
    <script src="../../../JS/dashboard.js"></script>

</body>
</html>
