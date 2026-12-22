
<?php
require_once __DIR__ . "/../PHP/session.php";
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="../css/Style.css" />
  <link rel="icon" href="../img/logo.png" type="image/x-icon" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
  <title>SEMS - Events</title>
</head>
<body>

<header>
  <div class="nav-container">
     <nav>
      <div class="nav-logo">
        <a href="Homepage.php">
          <img src="../img/logo.png" alt="Logo" />
        </a>
      </div>

      <div class="nav-bar">
        <ul>
          <li><a href="Homepage.php">Home</a></li>
          <li><a href="Aboutus.php">About</a></li>
          <li><a href="Events.php">Events</a></li>
          <li><a href="Contactus.php">Contact Us</a></li>
        </ul>
      </div>

      <div class="nav-button">

        <?php if (isset($_SESSION["user_id"])): ?>

          <details class="profile-menu">
            <summary>
              <i class="fa-solid fa-circle-user"></i>
              <?= htmlspecialchars($_SESSION["full_name"] ?? "My Account") ?>
              <i class="fa-solid fa-chevron-down"></i>
            </summary>

            <div class="profile-dropdown">
              <a href="../PHP/dashboard.php">
                <i class="fa-solid fa-gauge"></i>
                My Dashboard
              </a>

              <?php if (($_SESSION["role"] ?? "") === "student"): ?>
                <a href="./loginsignup/Becomehost.php">
                  <i class="fa-solid fa-user-plus"></i>
                  Become a Host
                </a>
              <?php endif; ?>

              <a href="../PHP/logout.php">
                <i class="fa-solid fa-right-from-bracket"></i>
                Logout
              </a>
            </div>
          </details>

        <?php else: ?>

          <button class="login-btn">
            <a href="./loginsignup/Adminlogin.php">Login</a>
          </button>

          <button class="login-btn">
            <a href="./loginsignup/signup.php">Sign Up</a>
          </button>

        <?php endif; ?>

        <div class="ham-menu">
          <span></span>
          <span></span>
          <span></span>
        </div>
      </div>
    </nav>
    <div class="off-screen-menu">
      <div class="close-menu"><span>&times;</span></div>
      <ul>
        <li><a href="Homepage.php">Home</a></li>
        <li><a href="Aboutus.php">About</a></li>
        <li><a href="Events.php">Events</a></li>
        <li><a href="Contactus.php">Contact Us</a></li>
        <li><button class="mobile-login"><a href="./loginsignup/Adminlogin.php">Login</a></button></li>
      </ul>
    </div>
  </div>
</header>

<section id="events-hero">
  <div class="container">
    <div class="events-hero-content">
      <span>UPCOMING EVENTS</span>
      <h1>Discover & Join <br />Amazing College Events</h1>
      <p>Explore workshops, hackathons, sports competitions, cultural festivals, seminars, and many more exciting events organized by students and approved event hosts.</p>
    </div>
  </div>
</section>

<section id="event-filter">
  <div class="container">
    <div class="filter-box">
      <div class="search-box">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" id="searchInput" placeholder="Search events..." />
      </div>
      <div class="category-box">
        <select id="categoryFilter">
          <option value="all">All Categories</option>
          <option value="Technology">Technology</option>
          <option value="Sports">Sports</option>
          <option value="Cultural">Cultural</option>
          <option value="Workshop">Workshop</option>
          <option value="Seminar">Seminar</option>
          <option value="Competition">Competition</option>
        </select>
      </div>
      <button class="search-btn" id="searchBtn">Search</button>
    </div>
  </div>
</section>

<section id="events-list">
  <div class="container">
    <div class="event-container">
      <div class="event-card">
        <img src="../img/event1.jpg" alt="Tech Fest" />
        <div class="event-content">
          <span class="event-category">Technology</span>
          <h3>Tech Fest 2026</h3>
          <p>Explore AI, Robotics, Web Development and exciting coding competitions.</p>
          <div class="event-info">
            <span><i class="fa-solid fa-calendar"></i> 12 Aug</span>
            <span><i class="fa-solid fa-clock"></i> 10:00 AM</span>
          </div>
          <div class="event-info"><span><i class="fa-solid fa-location-dot"></i> College Hall</span></div>
          <button>View Details</button>
        </div>
      </div>

      <div class="event-card">
        <img src="../img/event2.jpg" alt="Hackathon" />
        <div class="event-content">
          <span class="event-category">Competition</span>
          <h3>24-Hour Hackathon</h3>
          <p>Build innovative solutions and compete with talented developers.</p>
          <div class="event-info">
            <span><i class="fa-solid fa-calendar"></i> 18 Aug</span>
            <span><i class="fa-solid fa-clock"></i> 09:00 AM</span>
          </div>
          <div class="event-info"><span><i class="fa-solid fa-location-dot"></i> Computer Lab</span></div>
          <button>View Details</button>
        </div>
      </div>

      <div class="event-card">
        <img src="../img/event3.jpg" alt="Sports" />
        <div class="event-content">
          <span class="event-category">Sports</span>
          <h3>Sports Meet</h3>
          <p>Participate in football, volleyball, cricket and athletics competitions.</p>
          <div class="event-info">
            <span><i class="fa-solid fa-calendar"></i> 22 Aug</span>
            <span><i class="fa-solid fa-clock"></i> 08:00 AM</span>
          </div>
          <div class="event-info"><span><i class="fa-solid fa-location-dot"></i> College Ground</span></div>
          <button>View Details</button>
        </div>
      </div>
    </div>
  </div>
</section>

<section id="featured-event">
  <div class="container">
    <div class="featured-main">
      <div class="featured-image"><img src="../img/featured-event.jpg" alt="Featured Event" /></div>
      <div class="featured-content">
        <span class="featured-badge">Featured Event</span>
        <h2>National Tech Fest 2026</h2>
        <p>Join one of the biggest technology events of the year. Participate in coding competitions, robotics exhibitions, AI workshops, startup pitching, and networking sessions with industry professionals.</p>
        <div class="featured-info">
          <div><i class="fa-solid fa-calendar-days"></i><span>25 August 2026</span></div>
          <div><i class="fa-solid fa-location-dot"></i><span>Times College</span></div>
          <div><i class="fa-solid fa-users"></i><span>500+ Participants</span></div>
        </div>
        <button class="featured-btn">Register Now</button>
      </div>
    </div>
  </div>
</section>

<footer id="footer">
  <div class="container">
    <div class="footer-main">
      <div class="footer-about">
        <img src="../img/logo.png" alt="Logo" />
        <p>Student Event Management System (SEMS) helps students, event organizers, and administrators manage college events efficiently through a single platform.</p>
      </div>
      <div class="footer-links">
        <h3>Quick Links</h3>
        <ul>
          <li><a href="Homepage.php">Home</a></li>
          <li><a href="Aboutus.php">About</a></li>
          <li><a href="Events.php">Events</a></li>
          <li><a href="Contactus.php">Contact</a></li>
        </ul>
      </div>
      <div class="footer-services">
        <h3>Services</h3>
        <ul>
          <li>Student Registration</li><li>Host Management</li><li>Event Approval</li><li>Event Registration</li>
        </ul>
      </div>
      <div class="footer-contact">
        <h3>Contact</h3>
        <div class="contact-item"><i class="fa-solid fa-location-dot"></i><span>Kathmandu, Nepal</span></div>
        <div class="contact-item"><i class="fa-solid fa-envelope"></i><span>timescollegeinfo@gmail.com</span></div>
        <div class="contact-item"><i class="fa-solid fa-phone"></i><span>+977-9841758496</span></div>
      </div>
    </div>
    <hr />
    <div class="footer-bottom"><p>© 2026 Student Event Management System. All Rights Reserved.</p></div>
  </div>
</footer>

<script src="../JS/Style.js"></script>
</body>
</html>
