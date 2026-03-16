<?php
// Initialize the session
session_start();

// Unset all of the session variables to wipe the slate clean
$_SESSION = array();

// Destroy the session entirely
session_destroy();

// Redirect the operative back to the login page
header("location: login.php");
exit;
?>