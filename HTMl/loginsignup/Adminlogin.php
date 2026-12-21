
<?php
// Start or continue the user session
require_once __DIR__ . "/../../PHP/session.php";

// Prevent browser from caching the login page
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

// Redirect logged-in users to their dashboard
if (isset($_SESSION["user_id"])) {
    header("Location: ../../PHP/dashboard.php");
    exit();
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <!-- CSS -->
    <link rel="stylesheet" href="../../css/Style.css" />

    <!-- Favicon -->
    <link rel="icon" href="../../img/logo.png" type="image/x-icon" />

    <!-- Font Awesome -->
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    />

    <title>SEMS - Login</title>
</head>

<body>

    <!-- Back Home -->

    <a href="../Homepage.php" class="back-home">
        <i class="fa-solid fa-arrow-left"></i>
        Back to Home
    </a>

    <!-- Login Section -->

    <section id="login">

        <div class="container">

            <div class="login-main">

                <!-- Left Side -->

                <div class="login-left">
                    <img src="../../img/login-illustration.jpg" alt="Login" />
                </div>

                <!-- Right Side -->

                <div class="login-right">

                    <h2>Welcome Back 👋</h2>

                    <p>
                        Login to continue managing and participating in college events.
                    </p>

                    <!-- Login Error Messages -->

                    <?php if (isset($_GET["error"])): ?>

                        <p style="color:#ef4444; margin:10px 0; font-size:14px;">

                            <?php
                            if ($_GET["error"] === "invalid") {
                                echo "Invalid Email, Student ID or Password!";
                            } elseif ($_GET["error"] === "inactive") {
                                echo "Your account is not active.";
                            } else {
                                echo "Something went wrong. Please try again.";
                            }
                            ?>

                        </p>

                    <?php endif; ?>

                    <!-- Login Form -->

                    <form
                        id="loginForm"
                        method="POST"
                        action="../../PHP/login.php"
                    >

                        <!-- Email or Student ID -->

                        <div class="input-box">

                            <i class="fa-solid fa-envelope"></i>

                            <input
                                type="text"
                                id="email"
                                name="email"
                                placeholder="College Email / Student ID"
                                autocomplete="username"
                                required
                            />

                        </div>

                        <!-- Password -->

                        <div class="input-box">

                            <i class="fa-solid fa-lock"></i>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Password"
                                autocomplete="current-password"
                                required
                            />

                        </div>

                        <!-- Login Options -->

                        <div class="login-option">

                            <label>
                                <input type="checkbox" name="remember_me" />
                                Remember Me
                            </label>

                            <a href="forgotpass.php">
                                Forgot Password?
                            </a>

                        </div>

                        <!-- Login Button -->

                        <button type="submit">Login</button>

                        <!-- Signup Links -->

                        <div class="login-links">

                            <p>
                                Don't have an account?
                                <a href="signup.php">Create Student Account</a>
                            </p>

                            <p>
                                Want to organize events?
                                <a href="Becomehost.php">Become an Event Host</a>
                            </p>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </section>

</body>
</html>
