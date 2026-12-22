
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
    <link rel="stylesheet" href="../../../css/studentevent.css" />

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    />

    <link rel="icon" href="../../../img/logo.png" type="image/x-icon" />

    <title>Student Events | SEMS</title>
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
                            <?php echo htmlspecialchars($_SESSION["full_name"]); ?>
                        </span>

                        <i class="fa-solid fa-chevron-down"></i>
                    </div>

                </div>
            </div>
        </div>
    </header>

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

                <li class="active">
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

            <section class="upcoming-events">

                <!-- Page Heading -->
                <div class="events-heading">
                    <div>
                        <h1>Explore Events</h1>
                        <p>Discover and participate in college events.</p>
                    </div>

                    <a href="../studentdashboard.php" class="events-back-btn">
                        <i class="fa-solid fa-arrow-left"></i>
                        Back to Dashboard
                    </a>
                </div>

                <!-- Search and Filters -->
                <div class="event-filters">

                    <div class="event-search">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input
                            type="text"
                            id="eventSearch"
                            placeholder="Search events..."
                        />
                    </div>

                    <select id="categoryFilter">
                        <option value="all">All Categories</option>
                        <option value="workshop">Workshop</option>
                        <option value="competition">Competition</option>
                        <option value="seminar">Seminar</option>
                        <option value="cultural">Cultural</option>
                    </select>

                    <select id="statusFilter">
                        <option value="all">All Status</option>
                        <option value="upcoming">Upcoming</option>
                        <option value="completed">Completed</option>
                    </select>

                </div>

                <!-- Events -->
                <div class="student-events-list" id="eventsList">

                    <!-- Event 1 -->
                    <div
                        class="student-event-card"
                        data-name="AI Workshop 2026"
                        data-category="workshop"
                        data-status="completed"
                    >

                        <img src="../../../img/event1.jpg" alt="AI Workshop" />

                        <div class="student-event-details">
                            <span class="event-category">Workshop</span>

                            <h3>AI Workshop 2026</h3>

                            <p>
                                <i class="fa-solid fa-location-dot"></i>
                                Computer Lab
                            </p>

                            <p>
                                <i class="fa-solid fa-calendar-days"></i>
                                15 July 2026
                            </p>

                            <span class="event-status completed">
                                Completed
                            </span>
                        </div>

                        <a href="./eventdetails.php?id=1" class="student-event-btn">
                            View Details
                        </a>

                    </div>

                    <!-- Event 2 -->
                    <div
                        class="student-event-card"
                        data-name="National Hackathon"
                        data-category="competition"
                        data-status="completed"
                    >

                        <img src="../../../img/event2.jpg" alt="Hackathon" />

                        <div class="student-event-details">
                            <span class="event-category">Competition</span>

                            <h3>National Hackathon</h3>

                            <p>
                                <i class="fa-solid fa-location-dot"></i>
                                Auditorium
                            </p>

                            <p>
                                <i class="fa-solid fa-calendar-days"></i>
                                20 July 2026
                            </p>

                            <span class="event-status completed">
                                Completed
                            </span>
                        </div>

                        <a href="./eventdetails.php?id=2" class="student-event-btn">
                            View Details
                        </a>

                    </div>

                </div>

                <!-- No Results Message -->
                <div id="noEventsMessage" class="no-events-message">
                    <i class="fa-solid fa-calendar-xmark"></i>
                    <h3>No Events Found</h3>
                    <p>Try changing your search or filters.</p>
                </div>

            </section>

        </main>
    </div>

    <script src="../../../JS/dashboard.js"></script>
    <script src="../../../JS/studentevent.js"></script>

</body>
</html>
