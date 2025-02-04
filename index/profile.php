<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: profile.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// DB connection
$conn = new mysqli('localhost', 'root', '', 'auction_db');

// Check connection
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Handle product deletion
if (isset($_GET['delete_product'])) {
    $product_id = intval($_GET['delete_product']);
    
    // Check if there are bids for the product
    $bidCheckQuery = "SELECT COUNT(*) FROM bids WHERE product_id = ?";
    $stmt = $conn->prepare($bidCheckQuery);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $stmt->bind_result($bidCount);
    $stmt->fetch();
    $stmt->close();
    
    if ($bidCount > 0) {
        echo '<div class="alert alert-warning">Cannot delete product. There are bids associated with this product.</div>';
    } else {
        // Delete product
        $deleteQuery = "DELETE FROM products WHERE product_id = ? AND user_id = ?";
        $stmt = $conn->prepare($deleteQuery);
        $stmt->bind_param("ii", $product_id, $user_id);
        
        if ($stmt->execute()) {
            echo '<div class="alert alert-success">Product deleted successfully.</div>';
        } else {
            echo '<div class="alert alert-danger">Error deleting product.</div>';
        }
        
        $stmt->close();
    }
}

// Fetch user details
$query = "SELECT name, email, phone, address FROM users WHERE user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($name, $email, $phone, $address);
$stmt->fetch();
$stmt->close();

// Fetch products submitted by the user
$productQuery = "
    SELECT p.product_id, p.name AS product_name, p.description, p.current_price, p.status, c.name AS category_name, s.name AS subcategory_name
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN subcategories s ON p.subcategory_id = s.id
    WHERE p.user_id = ?
";
$stmt = $conn->prepare($productQuery);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$products = $result->fetch_all(MYSQLI_ASSOC);

// Count products and pending approvals
$totalProducts = count($products);
$pendingProducts = count(array_filter($products, fn($product) => $product['status'] === 'pending'));

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile - Online Auction System</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f7fa; /* Soft background color */
        }
        .profile-info {
            border: 1px solid #ddd;
            padding: 20px;
            border-radius: 10px;
            background-color: #ffffff;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        h2 {
            color: #0056b3; /* Primary heading color */
        }
        .highlighted {
            font-weight: bold;
            color: #28a745; /* Green for highlights */
        }
        .card {
            margin-bottom: 30px;
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        .card-title {
            font-weight: bold;
            color: #333;
        }
        .sidebar {
            border: 1px solid #ddd;
            padding: 20px;
            border-radius: 10px;
            background-color: #ffffff;
            position: sticky;
            top: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }
        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #004085;
        }
        .btn-warning {
            background-color: #ffc107;
            border-color: #ffc107;
        }
        .btn-warning:hover {
            background-color: #e0a800;
            border-color: #d39e00;
        }
        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
        }
        .btn-danger:hover {
            background-color: #c82333;
            border-color: #bd2130;
        }
        .table th, .table td {
            vertical-align: middle;
        }
        .alert {
            margin-top: 20px;
        }
    </style>
</head>
<body>

    <?php include 'navbar.php'; ?>

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8">
                <div class="profile-info">
                    <h2>User Profile</h2>
                    <p><strong>Name:</strong> <?php echo htmlspecialchars($name); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($phone); ?></p>
                    <p><strong>Address:</strong> <?php echo htmlspecialchars($address); ?></p>
                    <a href="/user/edit_profile.php" class="btn btn-primary mt-3">Edit Profile</a>
                </div>

                <h3>Products Submitted for Auction</h3>
                <div class="row">
                    <?php if (empty($products)): ?>
                        <p>No products found.</p>
                    <?php else: ?>
                        <?php foreach ($products as $product): ?>
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo htmlspecialchars($product['product_name']); ?></h5>
                                    <p class="card-text"><?php echo htmlspecialchars($product['description']); ?></p>
                                    <p><strong>Category:</strong> <?php echo htmlspecialchars($product['category_name']); ?></p>
                                    <p><strong>Subcategory:</strong> <?php echo htmlspecialchars($product['subcategory_name']); ?></p>
                                    <p><strong>Current Price:</strong> $<?php echo htmlspecialchars($product['current_price']); ?></p>
                                    <p><strong>Status:</strong> <?php echo htmlspecialchars($product['status']); ?></p>
                                    <div>
                                        <?php if (!empty($bids[$product['product_id']])): ?>
                                            <h6>Bidders:</h6>
                                            <ul>
                                                <?php foreach ($bids[$product['product_id']] as $bid): ?>
                                                <li>
                                                    <strong><?php echo htmlspecialchars($bid['bidder_name']); ?>:</strong>
                                                    $<?php echo htmlspecialchars($bid['bid_amount']); ?> at <?php echo htmlspecialchars($bid['bid_time']); ?>
                                                </li>
                                                <?php endforeach; ?>
                                            </ul>
                                        <?php else: ?>
                                            <p>No bids yet.</p>
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <?php
                                        // Check if product has bids
                                        $hasBids = !empty($bids[$product['product_id']]);
                                        ?>
                                        <?php if ($hasBids): ?>
                                            <span class="text-muted">Cannot delete</span>
                                        <?php else: ?>
                                            <a href="edit_product.php?product_id=<?php echo $product['product_id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                            <a href="profile.php?delete_product=<?php echo $product['product_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this product?');">Delete</a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <h3>Ongoing Bidding</h3>
                <?php if (!empty($bids)): ?>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Product Name</th>
                                    <th>Current Price</th>
                                    <th>Highest Bidder</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($bids as $bid): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($bid['product_name']); ?></td>
                                        <td>$<?php echo htmlspecialchars($bid['current_price']); ?></td>
                                        <td><?php echo htmlspecialchars($bid['highest_bidder']); ?></td>
                                        <td>
                                            <a href="place_bids.php?product_id=<?php echo $bid['product_id']; ?>" class="btn btn-primary btn-sm">Place Bid</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p>No ongoing bids.</p>
                <?php endif; ?>
            </div>

            <div class="col-md-4">
                <div class="sidebar">
                    <h4>Statistics</h4>
                    <p>Total Products: <span class="highlighted"><?php echo $totalProducts; ?></span></p>
                    <p>Pending Approval: <span class="highlighted"><?php echo $pendingProducts; ?></span></p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
