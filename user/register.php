<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Database connection
    $conn = new mysqli('localhost', 'root', '', 'auction_db');

    if ($conn->connect_error) {
        die('Connection failed: ' . $conn->connect_error);
    }

    // Retrieve and sanitize form inputs
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirmPassword = trim($_POST['confirm_password'] ?? '');
    $error = '';

    // Server-side validation
    if (empty($name) || empty($email) || empty($phone) || empty($address) || empty($password) || empty($confirmPassword)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif (!preg_match('/^[0-9]{10}$/', $phone)) {
        $error = "Phone number must be 10 digits.";
    } elseif ($password !== $confirmPassword) {
        $error = "Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long.";
    }

    // Check if email already exists
    if (empty($error)) {
        $emailCheckQuery = "SELECT COUNT(*) FROM users WHERE email = ?";
        $stmt = $conn->prepare($emailCheckQuery);
        if ($stmt) {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->bind_result($emailCount);
            $stmt->fetch();
            $stmt->close();

            if ($emailCount > 0) {
                $error = "Email is already registered.";
            }
        } else {
            $error = "Database query failed.";
        }
    }

    // Proceed if no errors
    if (empty($error)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $query = "INSERT INTO users (name, email, phone, address, password) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($query);

        if ($stmt) {
            $stmt->bind_param("sssss", $name, $email, $phone, $address, $hashedPassword);
            if ($stmt->execute()) {
                // Registration successful, redirect to login page
                header("Location: login.php");
                exit();
            } else {
                $error = "Registration failed. Please try again.";
            }
            $stmt->close();
        } else {
            $error = "Database query failed.";
        }
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration - Online Auction System</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #e9ecef;
        }
        .container {
            max-width: 600px;
            margin-top: 100px;
            padding: 20px;
            background-color: white;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .form-control {
            border: 1px solid #007bff; /* Primary color border */
        }
        .form-control:focus {
            border-color: #0056b3; /* Darker shade on focus */
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
        }
        .btn-primary {
            background-color: #007bff; /* Primary color */
            border-color: #007bff;
        }
        .btn-primary:hover {
            background-color: #0056b3; /* Darker shade on hover */
            border-color: #0056b3;
        }
        .error {
            color: red;
        }
        .input-feedback {
            display: none;
            font-size: 0.9em;
        }
        .arrow-link {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 20px;
            text-decoration: none;
            color: #007bff;
        }
        .arrow-link:hover {
            text-decoration: underline;
        }
        .arrow {
            margin-left: 8px;
            font-size: 1.2em; /* Adjust size as needed */
        }
    </style>
    <script>
        function validateForm() {
            var form = document.forms["registrationForm"];
            var name = form["name"].value.trim();
            var email = form["email"].value.trim();
            var phone = form["phone"].value.trim();
            var address = form["address"].value.trim();
            var password = form["password"].value;
            var confirmPassword = form["confirm_password"].value;

            // Reset feedback
            document.querySelectorAll('.input-feedback').forEach(function (el) {
                el.style.display = 'none';
            });

            var valid = true;

            if (name === "") {
                document.getElementById("name-feedback").style.display = "block";
                valid = false;
            }

            var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(email)) {
                document.getElementById("email-feedback").style.display = "block";
                valid = false;
            }

            var phonePattern = /^\d{10}$/;
            if (!phonePattern.test(phone)) {
                document.getElementById("phone-feedback").style.display = "block";
                valid = false;
            }

            if (password.length < 6) {
                document.getElementById("password-feedback").style.display = "block";
                valid = false;
            }

            if (password !== confirmPassword) {
                document.getElementById("confirm-password-feedback").style.display = "block";
                valid = false;
            }

            return valid;
        }
    </script>
</head>
<body>

    <div class="container">
        <h1 class="text-center">User Registration</h1>
        <a href="login.php" class="arrow-link">
            Go to Login
            <span class="arrow">➡️</span>
        </a>
        
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger" role="alert">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form name="registrationForm" action="register.php" method="post" onsubmit="return validateForm()">
            <div class="form-group">
                <label for="name">Name:</label>
                <input 
                    type="text" 
                    class="form-control" 
                    id="name" 
                    name="name" 
                    value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>" 
                    required
                >
                <small id="name-feedback" class="input-feedback text-danger">Name is required.</small>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input 
                    type="email" 
                    class="form-control" 
                    id="email" 
                    name="email" 
                    value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" 
                    required
                >
                <small id="email-feedback" class="input-feedback text-danger">Invalid email format.</small>
            </div>
            <div class="form-group">
                <label for="phone">Phone Number:</label>
                <input 
                    type="text" 
                    class="form-control" 
                    id="phone" 
                    name="phone" 
                    value="<?php echo isset($phone) ? htmlspecialchars($phone) : ''; ?>" 
                    required
                >
                <small id="phone-feedback" class="input-feedback text-danger">Phone number must be 10 digits.</small>
            </div>
            <div class="form-group">
                <label for="address">Address:</label>
                <input 
                    type="text" 
                    class="form-control" 
                    id="address" 
                    name="address" 
                    value="<?php echo isset($address) ? htmlspecialchars($address) : ''; ?>" 
                    required
                >
                <small id="address-feedback" class="input-feedback text-danger">Address is required.</small>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input 
                    type="password" 
                    class="form-control" 
                    id="password" 
                    name="password" 
                    required
                >
                <small id="password-feedback" class="input-feedback text-danger">Password must be at least 6 characters long.</small>
            </div>
            <div class="form-group">
                <label for="confirm_password">Confirm Password:</label>
                <input 
                    type="password" 
                    class="form-control" 
                    id="confirm_password" 
                    name="confirm_password" 
                    required
                >
                <small id="confirm-password-feedback" class="input-feedback text-danger">Passwords do not match.</small>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Register</button>
        </form>

       
    </div>

    <!-- Bootstrap JS (optional) -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
