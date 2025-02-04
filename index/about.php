<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: /user/login.php');
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Online Auction System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'navbar.php'; ?>
    <!-- <div class="navbar">
        <a href="../index.php">Home</a>
        <a href="../about.php">About Us</a>
        <a href="../login.php">Login</a>
        <a href="../register.php">Register</a>
    </div> -->

    <div class="container">
        <h2>Our Mission</h2>
        <p>We aim to provide a seamless and secure online auction experience for all users.</p>
    </div>



</body>
</html>
