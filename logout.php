<?php 
session_start();

// Clear all session variables
$_SESSION = array();

// Destroy session cookies if available
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 86400, '/');
}

// Destroy session
session_destroy();

// Redirect safely to login page
header('Location: index.php');
exit();
?>