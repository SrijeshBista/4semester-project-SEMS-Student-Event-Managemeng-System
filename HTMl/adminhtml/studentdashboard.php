
<?php
require_once __DIR__ . "/../../PHP/session.php";

// Prevent caching of the protected dashboard
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

// Check whether the user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: ../loginsignup/Adminlogin.php");
    exit();
}

// Only students can access this dashboard
if (($_SESSION["role"] ?? "") !== "student") {
    header("Location: ../../PHP/dashboard.php");
    exit();
}

// Get the logged-in student's information
$studentName = htmlspecialchars($_SESSION["full_name"] ?? "Student");
$studentEmail = htmlspecialchars($_SESSION["email"] ?? "");
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <link rel="stylesheet" href="../../css/Style.css" />
    <link rel="icon" href="../../img/logo.png" type="image/x-icon" />

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    />

    <title>Student Dashboard | SEMS</title>
</head>

<body>

    <!-- Dashboard Navbar -->

    <header id="dashboard-navbar">
        <div class="container">

            <div class="dashboard-nav">

                <!-- Logo -->

                <div class="nav-logo">
                    <a href="../Homepage.php">
                        <img src="../../img/logo.png" alt="SEMS Logo" />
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

                    <a href="#" class="notification">
                        <i class="fa-solid fa-bell"></i>
                    </a>

                    <div class="profile-info">
                        <img src="../../img/student-avatar.png" alt="Student" />

                        <span><?php echo $studentName; ?></span>

                        <i class="fa-solid fa-chevron-down"></i>
                    </div>

                </div>

            </div>
        </div>
    </header>


    <!-- Sidebar -->

    <div class="sidebar-overlay"></div>

    <div class="dashboard-container">

        <aside class="sidebar">

            <ul>

                <li class="active">
                    <a href="#">
                        <i class="fa-solid fa-house"></i>
                        Dashboard
                    </a>
                </li>

                <li>
                    <a href="./student/studentevent.php">
                        <i class="fa-solid fa-calendar-days"></i>
                        Events
                    </a>
                </li>

                <li>
                    <a href="./student/registrations.php">
                        <i class="fa-solid fa-bookmark"></i>
                        My Registrations
                    </a>
                </li>

                <li>
                    <a href="./student/notifications.php">
                        <i class="fa-solid fa-bell"></i>
                        Notifications
                    </a>
                </li>

                 <li>
                    <a href="./student/eventhistory.php">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                        Event History
                    </a>
                </li>

                <li>
                    <a href="./student/profile.php">
                        <i class="fa-solid fa-user"></i>
                        Profile
                    </a>
                </li>

                <!-- Logout -->

                <li class="logout">
                    <a href="../../PHP/logout.php">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        Logout
                    </a>
                </li>

            </ul>

        </aside>


        <!-- Main Content -->

        <main class="dashboard-content">

            <!-- Welcome Section -->

            <section class="welcome-section">

                <div class="welcome-text">

                    <h1>Welcome Back, <?php echo $studentName; ?> 👋</h1>

                    <p>
                        Stay updated with your registered events, upcoming activities, and
                        latest college announcements.
                    </p>

                </div>

            </section>


            <!-- Statistics Cards -->

            <section class="dashboard-cards">

                <div class="card">

                    <div class="card-icon blue">
                        <i class="fa-solid fa-calendar-days"></i>
                    </div>

                    <div class="card-info">
                        <h2>18</h2>
                        <p>Total Events</p>
                    </div>

                </div>


                <div class="card">

                    <div class="card-icon green">
                        <i class="fa-solid fa-bookmark"></i>
                    </div>

                    <div class="card-info">
                        <h2>6</h2>
                        <p>Registered</p>
                    </div>

                </div>


                <div class="card">

                    <div class="card-icon orange">
                        <i class="fa-solid fa-clock"></i>
                    </div>

                    <div class="card-info">
                        <h2>3</h2>
                        <p>Upcoming</p>
                    </div>

                </div>


                <div class="card">

                    <div class="card-icon purple">
                        <i class="fa-solid fa-award"></i>
                    </div>

                    <div class="card-info">
                        <h2>2</h2>
                        <p>Certificates</p>
                    </div>

                </div>

            </section>

        </main>

    </div>


    <!-- Dashboard JavaScript -->

    <script src="../../JS/dashboard.js"></script>

</body>
</html>
