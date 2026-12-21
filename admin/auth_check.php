<?php
// Include at the top of admin AJAX/helper pages that do not use header.php.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION["login"]) || $_SESSION["login"] != "true") {
    http_response_code(403);
    exit("Please log in");
}
