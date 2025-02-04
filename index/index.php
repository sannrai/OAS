<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: /user/login.php');
    exit();
}

// Include database connection
include 'db_connection.php';

// Fetch categories and subcategories
$categories = [];
$categoryQuery = "SELECT * FROM categories";
$categoryResult = mysqli_query($conn, $categoryQuery);

while ($row = mysqli_fetch_assoc($categoryResult)) {
    $categories[] = $row;
}

// Fetch products based on selected subcategory
$selectedSubcategory = isset($_GET['subcategory_id']) ? $_GET['subcategory_id'] : null;

$productQuery = "SELECT * FROM products WHERE 1=1";
if ($selectedSubcategory) {
    $productQuery .= " AND subcategory_id = $selectedSubcategory";
}
$productResult = mysqli_query($conn, $productQuery);

// Check if the "home" is selected
$showHomeCard = !isset($_GET['subcategory_id']);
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
            background-color: #f8f9fa; /* Light grey background */
            color: #333;
        }

        .container {
            margin-top: 30px;
        }

        .section {
            margin-bottom: 30px;
            padding: 20px;
            border-radius: 8px;
            background-color: #fff; /* White background */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Lighter shadow */
        }

        .section h2, .section h3 {
            color: #007bff; /* Bootstrap primary color */
            font-weight: 600;
        }

        .btn-primary {
            background-color: #007bff; /* Bootstrap primary color */
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            transition: background-color 0.3s ease;
            color: #fff;
        }

        .btn-primary:hover {
            background-color: #0056b3; /* Darker shade on hover */
        }

        .card {
            border: none;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Lighter shadow */
            background-color: #fff;
            color: #333;
            padding: 20px;
            text-align: center;
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px); /* Slight lift effect on hover */
        }

        .card-body {
            padding: 20px;
        }

        .sidebar {
            background-color: #343a40;
            padding: 20px;
            border-radius: 8px;
            color: #fff;
        }

        .sidebar h4 {
            color: #ffc107; /* Bootstrap warning color */
        }

        .sidebar a {
            color: #ffc107;
            text-decoration: none;
            display: block;
            padding: 10px 15px;
            margin-bottom: 10px;
            border-radius: 5px;
            transition: background-color 0.3s ease;
            background-color: transparent;
        }

        .sidebar a:hover {
            background-color: #495057; /* Slightly darker grey on hover */
            color: #fff;
        }

        .dropdown-menu {
            background-color: #343a40; /* Sidebar color */
            border: none;
            padding: 10px;
            min-width: 200px;
        }

        .dropdown-item {
            color: #ffc107; /* Bootstrap warning color */
            text-decoration: none;
            padding: 10px;
            border-radius: 5px;
        }

        .dropdown-item:hover {
            background-color: #495057; /* Darker grey on hover */
            color: #fff;
        }

        .dropdown:hover .dropdown-menu {
            display: block;
        }

        .search-bar {
            width: 100%;
            margin: 20px 0;
        }

        .search-bar input {
            border-radius: 50px;
            padding: 10px 20px;
            width: calc(100% - 50px);
            border: 1px solid #ffc107; /* Bootstrap warning color */
        }

        .search-bar button {
            border-radius: 50px;
            padding: 10px 20px;
            border: none;
            background-color: #ffc107;
            color: #333;
            transition: background-color 0.3s ease;
        }

        .search-bar button:hover {
            background-color: #e0a800; /* Darker shade on hover */
        }

        .tagline {
            font-size: 1.8rem;
            color: #007bff; /* Bootstrap primary color */
            font-weight: bold;
            margin-bottom: 20px;
        }

        .card img {
            border-radius: 5px;
            max-height: 200px;
            object-fit: cover;
        }
        .search-bar {
    display: flex;
    justify-content: space-between;
}

.search-bar input {
    border-radius: 5px;
    padding: 10px;
    border: 1px solid #007bff; /* Match primary color */
    width: 80%; /* Adjust as needed */
}

.search-bar button {
    border: none;
    padding: 10px;
    background-color: #007bff; /* Match primary color */
    color: white;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.search-bar button:hover {
    background-color: #0056b3; /* Darker shade on hover */
}
footer a {
    text-decoration: none;
    transition: color 0.3s ease;
}

footer a:hover {
    color: #ffc107; /* Highlight color on hover */
}
html, body {
    height: 100%; /* Set full height for the html and body */
    margin: 0; /* Remove default margins */
}

body {
    display: flex;
    flex-direction: column; /* Stack children vertically */
}

.main-content {
    flex: 1; /* This allows the main content to take up remaining space */
}

footer {
    background-color: #343a40; /* Dark background */
    color: white; /* White text color */
    padding: 20px; /* Padding for spacing */
}


    </style>
</head>
<body>

    <?php include 'navbar.php'; ?>

    <div class="container">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3">
                <div class="sidebar">
                    <h4>Navigation</h4>
                    <a href="index.php">Home</a>
                    <h4>Categories</h4>
                    <?php foreach ($categories as $category): ?>
                        <div class="dropdown">
                            <a class="dropdown-toggle"><?= $category['name'] ?></a>
                            <div class="dropdown-menu">
                                <?php
                                $subcategoryQuery = "SELECT * FROM subcategories WHERE category_id = " . $category['id'];
                                $subcategoryResult = mysqli_query($conn, $subcategoryQuery);
                                while ($subcategory = mysqli_fetch_assoc($subcategoryResult)):
                                ?>
                                    <a href="index.php?subcategory_id=<?= $subcategory['id'] ?>" class="dropdown-item"><?= $subcategory['name'] ?></a>
                                <?php endwhile; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Main Content -->
 
            <div class="col-md-9">
                <?php if ($showHomeCard): ?>
                    <!-- Combined Home Section -->
                    <div class="section text-center">
                        <div class="tagline">Welcome to the Antique Online Auction System</div>
                        <div class="card">
                            <h3>Manage Your Auctions</h3>
                            <p>Effortlessly add new products and view available products for auction.</p>
                            
                            <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'seller'): ?>
                                <p><a class="btn btn-primary mr-2" href="add_products.php">Add Products</a></p>
                            <?php endif; ?>
                            
                            <p><a class="btn btn-primary" href="view_products.php">View Available Products</a></p>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- Products Section -->
                    <div class="section">
                        <h3>Products</h3>
                        <div class="row">
                            <?php while ($product = mysqli_fetch_assoc($productResult)): ?>
                                <div class="col-md-4">
                                    <div class="card">
                                        <img src="<?= $product['image'] ?>" class="card-img-top" alt="<?= $product['name'] ?>">
                                        <div class="card-body">
                                            <h5 class="card-title"><?= $product['name'] ?></h5>
                                            <p class="card-text"><?= $product['description'] ?></p>
                                            <p class="card-text"><strong>Price:</strong> $<?= $product['starting_price'] ?></p>
                                            <a href="place_bids.php?product_id=<?= $product['product_id'] ?>" class="btn btn-primary">View Details</a>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <footer class="text-center mt-4" style="background-color: #343a40; color: white; padding: 20px;">
    <div class="container">
        <h5>Quick Links</h5>
        <ul class="list-unstyled">
            <li><a href="about.php" style="color: white;">About Us</a></li>
            <li><a href="contact/contact.php" style="color: white;">Contact</a></li>
            <li><a href="contact/terms.php" style="color: white;">Terms of Service</a></li>
        </ul>
        <h5>Follow Us</h5>
        <div>
            <a href="https://facebook.com" target="_blank" style="color: white; margin-right: 10px;">Facebook</a>
            <a href="https://twitter.com" target="_blank" style="color: white; margin-right: 10px;">Twitter</a>
            <a href="https://instagram.com" target="_blank" style="color: white;">Instagram</a>
        </div>
        <p>&copy; <?= date("Y") ?> Antique Online Auction System. All rights reserved.</p>
    </div>
</footer>


    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
