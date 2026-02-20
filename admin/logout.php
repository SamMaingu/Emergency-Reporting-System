<?php
// Initialize the session
session_start();

// Unset all session variables specific to the admin
unset($_SESSION["admin_loggedin"]);
unset($_SESSION["admin_id"]);
unset($_SESSION["admin_username"]);

// For a more complete logout, you can unset all session data
// $_SESSION = array();

// Destroy the session
session_destroy();

// Redirect to the admin login page
header("location: index.php");
exit;
?>
