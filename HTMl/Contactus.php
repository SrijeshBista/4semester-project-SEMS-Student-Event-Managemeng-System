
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
  <title>SEMS - Contact</title>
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

<section id="contact-hero">
  <div class="container">
    <div class="contact-hero-content">
      <span>GET IN TOUCH</span>
      <h1>Contact Us</h1>
      <p>Have questions about events or need assistance? We're here to help you. Reach out to our team anytime.</p>
    </div>
  </div>
</section>

<section id="contact-info">
  <div class="container">
    <div class="section-title">
      <h2>Get In Touch</h2>
      <p>We'd love to hear from you. Feel free to contact us through any of the following methods.</p>
    </div>
    <div class="contact-info-main">
      <div class="info-card">
        <div class="info-icon"><i class="fa-solid fa-location-dot"></i></div>
        <h3>Address</h3>
        <p>Dillibazar, Kathmandu, Nepal</p>
      </div>
      <div class="info-card">
        <div class="info-icon"><i class="fa-solid fa-envelope"></i></div>
        <h3>Email</h3>
        <p>semsinfo@gmail.com</p>
      </div>
      <div class="info-card">
        <div class="info-icon"><i class="fa-solid fa-phone"></i></div>
        <h3>Phone</h3>
        <p>+977-9841758496</p>
      </div>
      <div class="info-card">
        <div class="info-icon"><i class="fa-solid fa-clock"></i></div>
        <h3>Office Hours</h3>
        <p>Sun - Fri <br />9:00 AM - 5:00 PM</p>
      </div>
    </div>
  </div>
</section>

<section id="contact-form">
  <div class="container">
    <div class="contact-form-main">
      <div class="form-left">
        <span>CONTACT FORM</span>
        <h2>Send Us a Message</h2>
        <p>Have a question, suggestion, or need support? Fill out the form below, and we'll get back to you as soon as possible.</p>
      </div>
      <div class="form-right">
        <form action="#">
          <div class="input-group">
            <input type="text" placeholder="Full Name" required />
            <input type="email" placeholder="Email Address" required />
          </div>
          <div class="input-group">
            <input type="text" placeholder="Subject" required />
            <input type="tel" placeholder="Phone Number" />
          </div>
          <textarea rows="8" placeholder="Write your message..." required></textarea>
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
