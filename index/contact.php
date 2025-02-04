<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <title>Contact Us - Online Auction System</title>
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

    <?php include 'navbar.php'; ?>  <!-- Adjusted path -->

    <div class="container">
        <h2>Contact Us</h2>
        <p>If you have any questions or need assistance, please fill out the form below or reach us at:</p>
        <p>Email: support@example.com</p>
        <p>Phone: (123) 456-7890</p>

        <form action="send_message.php" method="POST">
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="message">Message</label>
                <textarea class="form-control" id="message" name="message" rows="4" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Send Message</button>
        </form>
    </div>

    <footer class="text-center mt-4">
        <div class="container">
            <h5>Quick Links</h5>
            <ul class="list-unstyled">
                <li><a href="../about.php" style="color: white;">About Us</a></li>
                <li><a href="terms.php" style="color: white;">Terms of Service</a></li>
            </ul>
            <p>&copy; <?= date("Y") ?> Antique Online Auction System. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
