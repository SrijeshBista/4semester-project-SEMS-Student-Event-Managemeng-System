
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
  <title>SEMS</title>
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
      <div class="close-menu">
        <span>&times;</span>
      </div>

      <ul>
        <li><a href="Homepage.php">Home</a></li>
        <li><a href="Aboutus.php">About</a></li>
        <li><a href="Events.php">Events</a></li>
        <li><a href="Contactus.php">Contact Us</a></li>

        <?php if (isset($_SESSION["user_id"])): ?>

          <li>
            <a href="../PHP/dashboard.php">My Dashboard</a>
          </li>

          <?php if (($_SESSION["role"] ?? "") === "student"): ?>
            <li>
              <a href="./loginsignup/Becomehost.php">Become a Host</a>
            </li>
          <?php endif; ?>

          <li>
            <a href="../PHP/logout.php">Logout</a>
          </li>

        <?php else: ?>

          <li>
            <a href="./loginsignup/Adminlogin.php">Login</a>
          </li>

          <li>
            <a href="./loginsignup/signup.php">Sign Up</a>
          </li>

        <?php endif; ?>
      </ul>
    </div>
  </div>
</header>

<section id="banner">
  <div class="container">
    <div class="bg-dark">
      <div class="bg">
        <img src="../img/banner-piucture.png" alt="Banner Picture" />
      </div>
      <div class="dark"></div>
    </div>

    <div class="banner-main">
      <div class="title">
        <h1>Organize, Manage & Join College Events</h1>
      </div>

      <div class="des">
        <p>Create memorable events, streamline approvals, and connect students through a single platform.</p>
      </div>

      <div class="btn">
        <button class="primary-btn">
          <a href="Events.php">Events</a>
        </button>

        <button class="secondary-btn">
          <a href="./loginsignup/Adminlogin.php">Become Host</a>
        </button>
      </div>
    </div>
  </div>
</section>

<section id="aboutus">
  <div class="container padding">
    <div class="about-title">
      <h2>About Us</h2>
      <p class="des-about">Connecting Students Through Smart Event Management</p>
    </div>

    <div class="aboutus-main">
      <div class="about-left">
        <div class="about-img">
          <img src="../img/aboutsection.png" alt="About SEMS" />
        </div>
      </div>

      <div class="about-right">
        <div class="about-text">
          <h3 class="title">Student Event Management System</h3>

          <p class="about-des">
            SEMS is a web-based platform designed to simplify college event planning and management. It enables students to participate in events, allows organizers to submit event proposals, and helps administrators manage approvals efficiently.
          </p>

          <div class="about-features">
            <div class="feature">✅ Easy Event Registration</div>
            <div class="feature">✅ Online Host Approval</div>
            <div class="feature">✅ Event Management Dashboard</div>
            <div class="feature">✅ Fast Communication</div>
          </div>

          <button class="primarybtn">
            <a href="Aboutus.php">Learn More ....</a>
          </button>
        </div>
      </div>
    </div>
  </div>
</section>

<section id="events">
  <div class="container">
    <div class="event-heading">
      <h2>Upcoming Events</h2>
      <p>Discover exciting college events, workshops, competitions, and cultural programs. Register and become a part of unforgettable experiences.</p>
    </div>

    <div class="event-container">

      <div class="event-card">
        <img src="../img/event1.jpg" alt="Tech Fest" />
        <div class="event-content">
          <span class="event-category">Technology</span>
          <h3>Tech Fest 2026</h3>
          <p>Join Nepal's biggest college technology festival with coding competitions and exhibitions.</p>
          <div class="event-info">
            <span>📅 20 July 2026</span>
            <span>📍 Auditorium</span>
          </div>
          <button onclick="window.location.href='Events.php'">View Details</button>
        </div>
      </div>

      <div class="event-card">
        <img src="../img/event2.jpg" alt="Hackathon" />
        <div class="event-content">
          <span class="event-category">Competition</span>
          <h3>Hackathon</h3>
          <p>Build innovative solutions within 24 hours and compete with talented developers.</p>
          <div class="event-info">
            <span>📅 25 July 2026</span>
            <span>📍 Computer Lab</span>
          </div>
          <button onclick="window.location.href='Events.php'">View Details</button>
        </div>
      </div>

      <div class="event-card">
        <img src="../img/event3.jpg" alt="Sports Week" />
        <div class="event-content">
          <span class="event-category">Sports</span>
          <h3>Sports Week</h3>
          <p>Participate in football, cricket, volleyball and many other exciting games.</p>
          <div class="event-info">
            <span>📅 10 August 2026</span>
            <span>📍 College Ground</span>
          </div>
          <button onclick="window.location.href='Events.php'">View Details</button>
        </div>
      </div>

    </div>
  </div>
</section>

<section id="contact">
  <div class="container">
    <div class="contact-heading">
      <h2>Contact Us</h2>
      <p>Have questions or need assistance? We'd love to hear from you. Reach out to us anytime.</p>
    </div>

    <div class="contact-main">
      <div class="contact-left">

        <div class="contact-card">
          <h3>📍 Address</h3>
          <p>The Time's Int'l College, Chalkhal dilibazer, Kathmandu, Nepal</p>
        </div>

        <div class="contact-card">
          <h3>📧 Email</h3>
          <p>timescollegeinfo@gmail.com</p>
        </div>

        <div class="contact-card">
          <h3>📞 Phone</h3>
          <p>+977-9841758496</p>
        </div>

        <div class="contact-card">
          <h3>🕒 Office Hours</h3>
          <p>Sunday - Friday<br />9:00 AM - 5:00 PM</p>
        </div>

      </div>

      <div class="contact-right">
        <form>
          <input type="text" placeholder="Your Name" required />
          <input type="email" placeholder="Your Email" required />
          <input type="text" placeholder="Subject" />
          <textarea rows="6" placeholder="Your Message"></textarea>
          <button type="submit">Send Message</button>
        </form>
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
          <li>Student Registration</li>
          <li>Host Management</li>
          <li>Event Approval</li>
          <li>Event Registration</li>
        </ul>
      </div>

      <div class="footer-contact">
        <h3>Contact</h3>
        <div class="contact-item">
          <i class="fa-solid fa-location-dot"></i>
          <span>Kathmandu, Nepal</span>
        </div>

        <div class="contact-item">
          <i class="fa-solid fa-envelope"></i>
          <span>timescollegeinfo@gmail.com</span>
        </div>

        <div class="contact-item">
          <i class="fa-solid fa-phone"></i>
          <span>+977-9841758496</span>
        </div>
      </div>

    </div>

    <hr />

    <div class="footer-bottom">
      <p>© 2026 Student Event Management System. All Rights Reserved.</p>
    </div>
  </div>
</footer>

<script src="../JS/Style.js"></script>

</body>
</html>
