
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
  <title>SEMS - About Us</title>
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

<section id="about-hero">
  <div class="container">
    <div class="about-hero-content">
      <span>ABOUT SEMS</span>
      <h1>Student Event <br />Management System</h1>
      <p>Discover how SEMS simplifies planning, organizing, and participating in college events through one centralized platform.</p>
    </div>
  </div>
</section>

<section id="about-sems">
  <div class="container">
    <div class="about-main">
      <div class="about-image"><img src="../img/sem.png" alt="About SEMS" /></div>
      <div class="about-content">
        <span>Who We Are</span>
        <h2>Student Event Management System</h2>
        <p>The Student Event Management System (SEMS) is a web-based platform developed to simplify the planning, approval, organization, and participation of college events. It provides an efficient way for students, event hosts, and administrators to collaborate through a centralized system.</p>
        <p>SEMS allows event hosts to submit event proposals, enables administrators to review and approve requests, and provides students with an easy way to explore and register for upcoming events. Our goal is to create a transparent, organized, and user-friendly event management experience.</p>
        <div class="about-feature-list">
          <div>✔ Easy Event Management</div>
          <div>✔ Online Host Approval</div>
          <div>✔ Student Registration</div>
          <div>✔ Centralized Platform</div>
        </div>
      </div>
    </div>
  </div>
</section>

<section id="mission-vision">
  <div class="container">
    <div class="section-title">
      <h2>Our Mission & Vision</h2>
      <p>Our mission and vision guide us in building an efficient and user-friendly platform that improves the way college events are organized and experienced.</p>
    </div>
    <div class="mission-main">
      <div class="mission-card">
        <div class="mission-icon">🎯</div>
        <h3>Our Mission</h3>
        <p>To simplify college event management by providing a centralized platform where administrators, hosts, and students can easily organize, manage, and participate in events.</p>
      </div>
      <div class="mission-card">
        <div class="mission-icon">🚀</div>
        <h3>Our Vision</h3>
        <p>To create a digital campus where every student can discover, join, and organize events with a seamless, secure, and modern experience.</p>
      </div>
    </div>
  </div>
</section>

<section id="why-sems">
  <div class="container">
    <div class="section-title">
      <h2>Why Choose SEMS?</h2>
      <p>SEMS provides an easy, secure, and efficient platform for managing college events. Our system helps students, hosts, and administrators work together seamlessly.</p>
    </div>
    <div class="why-grid">
      <div class="why-card">
        <div class="why-icon"><i class="fa-solid fa-calendar-check"></i></div>
        <h3>Easy Event Management</h3>
        <p>Create, organize, and manage college events with a simple and user-friendly interface.</p>
      </div>
      <div class="why-card">
        <div class="why-icon"><i class="fa-solid fa-user-shield"></i></div>
        <h3>Secure System</h3>
        <p>Role-based access ensures secure management for administrators, hosts, and students.</p>
      </div>
      <div class="why-card">
        <div class="why-icon"><i class="fa-solid fa-clock"></i></div>
        <h3>Quick Approval</h3>
        <p>Hosts can submit event proposals online, making the approval process faster and more efficient.</p>
      </div>
      <div class="why-card">
        <div class="why-icon"><i class="fa-solid fa-users"></i></div>
        <h3>Student Friendly</h3>
        <p>Students can easily browse, register, and participate in upcoming college events.</p>
      </div>
      <div class="why-card">
        <div class="why-icon"><i class="fa-solid fa-chart-line"></i></div>
        <h3>Centralized Platform</h3>
        <p>Manage all college events from one place without paperwork or manual tracking.</p>
      </div>
      <div class="why-card">
        <div class="why-icon"><i class="fa-solid fa-bolt"></i></div>
        <h3>Fast & Responsive</h3>
        <p>Optimized for desktops, tablets, and mobile devices to provide a smooth experience.</p>
      </div>
    </div>
  </div>
</section>

<section id="services">
  <div class="container">
    <div class="section-title">
      <h2>Our Services</h2>
      <p>SEMS offers a complete solution for managing college events, making the experience simple, secure, and efficient for administrators, hosts, and students.</p>
    </div>
    <div class="services-grid">
      <div class="service-card">
        <div class="service-icon"><i class="fa-solid fa-calendar-plus"></i></div>
        <h3>Event Creation</h3>
        <p>Approved hosts can easily create and manage college events with all necessary details.</p>
      </div>
      <div class="service-card">
        <div class="service-icon"><i class="fa-solid fa-user-check"></i></div>
        <h3>Online Registration</h3>
        <p>Students can register for upcoming events through a simple online registration process.</p>
      </div>
      <div class="service-card">
        <div class="service-icon"><i class="fa-solid fa-user-tie"></i></div>
        <h3>Host Management</h3>
        <p>The system allows administrators to approve and manage event hosts efficiently.</p>
      </div>
      <div class="service-card">
        <div class="service-icon"><i class="fa-solid fa-circle-check"></i></div>
        <h3>Event Approval</h3>
        <p>Every event proposal is reviewed and approved by the administrator before publication.</p>
      </div>
      <div class="service-card">
        <div class="service-icon"><i class="fa-solid fa-bell"></i></div>
        <h3>Event Notification</h3>
        <p>Students receive updates about upcoming events and important announcements.</p>
      </div>
      <div class="service-card">
        <div class="service-icon"><i class="fa-solid fa-chart-column"></i></div>
        <h3>Dashboard & Reports</h3>
        <p>Administrators and hosts can monitor events, registrations, and overall activity.</p>
      </div>
    </div>
  </div>
</section>

<section id="how-it-works">
  <div class="container">
    <div class="section-title">
      <h2>How SEMS Works</h2>
      <p>SEMS follows a simple workflow that connects event hosts, administrators, and students through one centralized platform.</p>
    </div>
    <div class="timeline">
      <div class="timeline-item">
        <div class="timeline-icon"><i class="fa-solid fa-file-circle-plus"></i></div>
        <h3>Submit Proposal</h3>
        <p>A student fills out the Become Host form with the event details and estimated budget.</p>
      </div>
      <div class="timeline-arrow"><i class="fa-solid fa-arrow-right"></i></div>
      <div class="timeline-item">
        <div class="timeline-icon"><i class="fa-solid fa-user-shield"></i></div>
        <h3>Admin Review</h3>
        <p>The administrator reviews the proposal and decides whether to approve or reject it.</p>
      </div>
      <div class="timeline-arrow"><i class="fa-solid fa-arrow-right"></i></div>
      <div class="timeline-item">
        <div class="timeline-icon"><i class="fa-solid fa-key"></i></div>
        <h3>Host Access</h3>
        <p>Once approved, the host receives login credentials for the Host Dashboard.</p>
      </div>
      <div class="timeline-arrow"><i class="fa-solid fa-arrow-right"></i></div>
      <div class="timeline-item">
        <div class="timeline-icon"><i class="fa-solid fa-calendar-days"></i></div>
        <h3>Create Event</h3>
        <p>The host creates and publishes the event with complete information.</p>
      </div>
      <div class="timeline-arrow"><i class="fa-solid fa-arrow-right"></i></div>
      <div class="timeline-item">
        <div class="timeline-icon"><i class="fa-solid fa-users"></i></div>
        <h3>Student Registration</h3>
        <p>Students browse available events and register online to participate.</p>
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
