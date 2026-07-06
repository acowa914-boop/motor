<?php
// admin_logout.php - Log out the admin
session_start();
session_unset();    // Remove all session variables
session_destroy();  // Destroy the session

// Redirect to the login page
header('Location: admin_login.php');
exit;
?>
