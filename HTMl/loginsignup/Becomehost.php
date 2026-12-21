
<?php
session_start();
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

    <title>SEMS - Become a Host</title>
</head>

<body>

    <!-- Back to Home -->
    <a href="../Homepage.php" class="back-home">
        <i class="fa-solid fa-arrow-left"></i>
        Back to Home
    </a>

    <!-- Banner Section -->
    <section id="host-hero">
        <div class="container">
            <div class="host-hero-content">

                <span>BECOME AN EVENT HOST</span>

                <h1>Turn Your Ideas Into Successful Events</h1>

                <p>
                    Become an Event Host and organize workshops, hackathons,
                    cultural programs, seminars, and competitions. Inspire
                    fellow students while developing your leadership and
                    management skills.
                </p>

            </div>
        </div>
    </section>

    <!-- Host Application Form -->
    <section id="host-application">
        <div class="container">
            <div class="host-main">

                <!-- LEFT SIDE -->
                <div class="host-left">

                    <span>WHY JOIN US?</span>

                    <h2>Become an Event Host</h2>

                    <p>
                        Take the lead in organizing exciting college events.
                        Gain practical experience, improve leadership skills,
                        and create memorable experiences for fellow students.
                    </p>

                    <div class="host-benefits">

                        <div class="benefit">
                            <i class="fa-solid fa-circle-check"></i>
                            Organize College Events
                        </div>

                        <div class="benefit">
                            <i class="fa-solid fa-circle-check"></i>
                            Manage Participants
                        </div>

                        <div class="benefit">
                            <i class="fa-solid fa-circle-check"></i>
                            Build Leadership Skills
                        </div>

                        <div class="benefit">
                            <i class="fa-solid fa-circle-check"></i>
                            Receive College Recognition
                        </div>

                    </div>

                    <img
                        src="../../img/host-illustration.jpg"
                        alt="Host Illustration"
                    />

                </div>

                <!-- RIGHT SIDE -->
                <div class="host-right">

                    <h2>Host Application Form</h2>

                    <form method="POST" action="">

                        <input
                            type="text"
                            name="full_name"
                            placeholder="Full Name"
                            required
                        />

                        <input
                            type="text"
                            name="student_id"
                            placeholder="Student ID"
                            required
                        />

                        <input
                            type="email"
                            name="email"
                            placeholder="College Email"
                            required
                        />

                        <input
                            type="tel"
                            name="phone"
                            placeholder="Phone Number"
                            required
                        />

                        <select name="department" required>
                            <option value="">Select Department</option>
                            <option value="BCA">BCA</option>
                            <option value="BBS">BBS</option>
                            <option value="BIM">BIM</option>
                            <option value="BIT">BIT</option>
                        </select>

                        <select name="semester" required>
                            <option value="">Select Semester</option>
                            <option value="1st Semester">1st Semester</option>
                            <option value="2nd Semester">2nd Semester</option>
                            <option value="3rd Semester">3rd Semester</option>
                            <option value="4th Semester">4th Semester</option>
                            <option value="5th Semester">5th Semester</option>
                            <option value="6th Semester">6th Semester</option>
                            <option value="7th Semester">7th Semester</option>
                            <option value="8th Semester">8th Semester</option>
                        </select>

                        <textarea
                            name="reason"
                            rows="5"
                            placeholder="Why do you want to become an Event Host?"
                            required
                        ></textarea>

                        <button type="submit">
                            Submit Application
                        </button>

                    </form>

                </div>

            </div>
        </div>
    </section>

</body>
</html>
