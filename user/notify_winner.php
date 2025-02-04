<?php
session_start();

// Database connection parameters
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

// Function to determine the auction winner
function getAuctionWinner($product_id, $conn) {
    $stmt = $conn->prepare("
        SELECT user_id, bid_amount, bid_time
        FROM bids
        WHERE product_id = ?
        ORDER BY bid_amount DESC, bid_time ASC
        LIMIT 1
    ");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $winner = $result->fetch_assoc();
    $stmt->close();
    
    return $winner;
}

// Function to send email to the winner
function sendWinnerEmail($winner, $product_id, $conn) {
    // Fetch product details
    $stmt = $conn->prepare("SELECT name FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    $stmt->close();

    // Fetch winner details
    $stmt = $conn->prepare("SELECT email FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $winner['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    $to = $user['email'];
    $subject = "Congratulations! You've Won the Auction";
    $message = "
        <html>
        <head>
            <title>Congratulations!</title>
        </head>
        <body>
            <p>Dear Winner,</p>
            <p>Congratulations! You have won the auction for the product <strong>" . htmlspecialchars($product['name']) . "</strong>.</p>
            <p>We will contact you soon with further details.</p>
            <p>Thank you for participating!</p>
            <p>Best regards,<br>Your Auction Team</p>
        </body>
        </html>
    ";
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= 'From: noreply@yourauctionwebsite.com' . "\r\n";

    mail($to, $subject, $message, $headers);
}

// Example usage
$product_id = 1; // Set this to the ID of the product being auctioned

// Ensure you handle errors and connection issues
try {
    // Check if the connection is already established; otherwise, create a new one
    if (!$conn) {
        $conn = new mysqli($servername, $username, $password, $dbname);
        if ($conn->connect_error) {
            throw new Exception("Connection failed: " . $conn->connect_error);
        }
    }

    // Determine the auction winner
    $winner = getAuctionWinner($product_id, $conn);
    if ($winner) {
        // Send email to the winner
        sendWinnerEmail($winner, $product_id, $conn);
        echo "Winner notified successfully.";
    } else {
        echo "No winner found for the auction.";
    }

    $conn->close();
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
