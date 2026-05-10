<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// If user is not logged in, kick them back to the login page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

/**
 * Professional Helper: Check if the user has a specific role
 * Use this to hide/show buttons based on the Packet Tracer zones
 */
function hasRole($role) {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === $role;
}
?>