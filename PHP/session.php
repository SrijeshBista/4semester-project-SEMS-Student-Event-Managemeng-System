
<?php

$sessionLifetime = 7 * 24 * 60 * 60;

// Keep session data for 7 days
ini_set("session.gc_maxlifetime", $sessionLifetime);

if (session_status() === PHP_SESSION_NONE) {

    // Keep the session cookie after closing the browser
    session_set_cookie_params([
        "lifetime" => $sessionLifetime,
        "path" => "/",
        "secure" => !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off",
        "httponly" => true,
        "samesite" => "Lax"
    ]);

    session_start();
}
?>
