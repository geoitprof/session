<?php
session_start();

// Store session type for redirect
$was_secure = isset($_SESSION['secure']) ? $_SESSION['secure'] : false;
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'Unknown';

// Clear all session data
session_unset();
session_destroy();

// Set a temporary session to show logout message
session_start();
$_SESSION['logout_message'] = "You have been successfully logged out as $username.";
$_SESSION['was_secure'] = $was_secure;

header("Location: index.php");
exit();
?>