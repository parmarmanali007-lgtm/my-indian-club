<?php
session_start();

// Clear all session variables
$_SESSION = array();

// Destroy current session
session_destroy();

echo "Logout Successful!";
?>
