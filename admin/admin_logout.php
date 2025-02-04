<?php
session_start();

// Destroy all sessions
session_destroy();

// Redirect to admin login page
header("Location: admin_login.php");
exit();
?>
