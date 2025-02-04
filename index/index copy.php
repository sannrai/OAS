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
    <title>Home - Online Auction System</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
    background-color: #f0f2f5; /* Light gray background for the entire page */
    color: #333; /* Dark text color for better readability */
}

/* Container Background Color */
.container {
    background-color: #ffffff; /* White background for the main container */
}

/* Section Background Color */
.section {
    background-color: rgba(255, 255, 255, 0.9); /* Slightly transparent white background for sections */
}

/* Card Background Color */
.card {
    background-color: #ffffff; /* White background for cards */
}

/* Button Background Color */
.btn-primary {
    background-color: #007bff; /* Blue background for primary buttons */
    border-color: #007bff; /* Blue border for primary buttons */
}

.btn-primary:hover {
    background-color: #0056b3; /* Darker blue on hover for primary buttons */
    border-color: #0056b3; /* Darker blue border on hover for primary buttons */
}
        body {
            background-image: url('path/to/your/auction-background.jpg');
            background-size: cover;
            background-position: center;
            color: #fff;
        }
        .container {
            margin-top: 30px;
        }
        .section {
            margin-bottom: 30px;
            padding: 20px;
            border-radius: 8px;
            background-color: rgba(248, 249, 250, 0.8); /* Semi-transparent background */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
        }
        .section h2, .section h3 {
            color: #343a40;
            font-weight: 600;
        }
        .btn-primary {
            background-color: #007bff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #0056b3;
        }
        .card {
            border: none;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        .card-body {
            padding: 20px;
        }
    </style>
</head>
<body>

    <?php include 'navbar.php'; ?>

    <div class="container">
        <!-- Welcome Section -->
        <div class="section text-center">
            <h2>Welcome to the Online Auction System</h2>
            <p>Explore and manage your auctions with ease.</p>
        </div>

        <!-- Add Products and View Products Sections -->
        <div class="section">
            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h3>Add Products</h3>
                            <p>Add new products to your auction system with just a few clicks.</p>
                            <p><a class="btn btn-primary" href="add_products.php">Add New Product</a></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h3>View Products</h3>
                            <p>View and manage the products that are available in the auction.</p>
                            <p><a class="btn btn-primary" href="view_products.php">View Available Products</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
