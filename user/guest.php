<?php
session_start();

// Optional: Set a session variable to indicate guest access
$_SESSION['guest'] = true;

// Redirect to the guest dashboard
header("Location: guest_dashboard.php");
exit();
?>
