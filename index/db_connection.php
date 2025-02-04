<?php
$servername = "localhost";
$username = "root";
$password = ""; // Replace this with your actual MySQL root password
$dbname = "auction_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
