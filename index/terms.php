<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <title>Terms of Service - Online Auction System</title>
    <style>
        body {
            background-color: #f8f9fa; /* Light grey background */
            color: #333;
        }
        .container {
            margin-top: 30px;
        }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

    <div class="container">
        <h2>Terms of Service</h2>
        <p>Welcome to the Antique Online Auction System. By using our services, you agree to the following terms:</p>
        
        <h5>1. Acceptance of Terms</h5>
        <p>By accessing our website, you agree to comply with and be bound by these terms and conditions.</p>
        
        <h5>2. User Accounts</h5>
        <p>You must create an account to access certain features of our website. You are responsible for maintaining the confidentiality of your account information.</p>
        
        <h5>3. Bidding and Auctions</h5>
        <p>All bids are binding and cannot be withdrawn once placed. Ensure that you understand the product and auction terms before bidding.</p>

        <h5>4. Privacy Policy</h5>
        <p>Your privacy is important to us. Please read our <a href="../privacy.php">Privacy Policy</a> for details on how we collect, use, and protect your personal information.</p>

        <h5>5. Changes to Terms</h5>
        <p>We reserve the right to modify these terms at any time. Continued use of the website signifies acceptance of the modified terms.</p>

        <h5>6. Contact Us</h5>
        <p>If you have any questions about these terms, please contact us through our <a href="contact.php">Contact Us</a> page.</p>
    </div>

    <footer class="text-center mt-4">
        <div class="container">
            <h5>Quick Links</h5>
            <ul class="list-unstyled">
                <li><a href="../about.php" style="color: white;">About Us</a></li>
                <li><a href="contact.php" style="color: white;">Contact</a></li>
            </ul>
            <p>&copy; <?= date("Y") ?> Antique Online Auction System. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
