<?php
// Start the session at the beginning of the file
session_start();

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

// Initialize the error message
$error = '';

if (isset($_POST['login'])) {
    // Get the form data
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Ensure email and password are not empty
    if (!empty($email) && !empty($password)) {
        // Query the database to verify the user
        $query = "SELECT * FROM users WHERE email = ?";
        $stmt = $conn->prepare($query);
        
        // Check if prepare was successful
        if ($stmt) {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();

            // Check if the user exists
            if ($user) {
                // Verify the password
                if (password_verify($password, $user['password'])) {
                    // If the password is correct, set the session variables
                    $_SESSION['user_id'] = $user['user_id']; // User's unique ID
                    $_SESSION['role'] = $user['role']; // Example if you have roles like 'buyer' or 'seller'

                    // Redirect to the homepage or profile page
                    header("Location: index.php");
                    exit();
                } else {
                    // Incorrect password
                    $error = 'Invalid email or password. Please try again.';
                }
            } else {
                // User not found
                $error = 'No account found with that email.';
            }
        } else {
            $error = 'Database error: Unable to prepare statement.';
        }
    } else {
        $error = 'Please fill in both fields.';
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login - Online Auction System</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .container {
            max-width: 400px;
            margin-top: 50px;
        }
        .error {
            color: red;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="text-center mb-4">
            <h1>User Login</h1>
        </div>

        <!-- Display error message if any -->
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger" role="alert">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <!-- Login Form -->
        <form action="login.php" method="post">
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block" name="login">Login</button>
        </form>

        <!-- Guest User Button -->
        <div class="text-center mt-3">
            <a href="guest.php" class="btn btn-secondary btn-block">Continue as Guest</a>
        </div>

        <div class="text-center mt-3">
            <a href="register.php" class="btn btn-secondary">Register Now</a>
        </div>
    </div>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.0.7/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
