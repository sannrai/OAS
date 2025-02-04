<?php
// This part will only execute if the user confirms the logout.
session_start(); // Start the session

if (isset($_POST['confirm_logout'])) {
    // Destroy all session data
    session_unset(); // Unset all session variables
    session_destroy(); // Destroy the session itself

    // Redirect the user to the login page or homepage
    header("Location: /admin/admin_login.php");
    exit(); // Ensure no further code is executed
}
?>

<!-- HTML and JavaScript to show confirmation before logging out -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout Confirmation</title>
    <script type="text/javascript">
        function confirmLogout() {
            var confirmation = confirm("Are you sure you want to logout?");
            if (confirmation) {
                // Submit the form to trigger PHP logout if the user confirms
                document.getElementById("logoutForm").submit();
            } else {
                // If the user cancels, redirect them back to the previous page
                window.location.href = "/admin/dashboard.php"; // Change this to your admin dashboard
            }
        }
    </script>
</head>
<body onload="confirmLogout();">
    <!-- This form will be submitted if the user confirms logout -->
    <form id="logoutForm" method="POST">
        <input type="hidden" name="confirm_logout" value="true">
    </form>
</body>
</html>
