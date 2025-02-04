<?php
// Start session
// session_start();

// Redirect to login page if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: /user/login.php');
    exit();
}

// Include database connection
require 'db_connection.php';

// Get the product_id from the URL if available (useful if recommendation is related to a specific product)
$product_id = isset($_GET['product_id']) ? (int)$_GET['product_id'] : null;

// Fetch category_id based on the product_id if it's provided
if ($product_id) {
    // Get the category_id for the given product_id
    $category_sql = "
        SELECT category_id
        FROM products
        WHERE product_id = ? AND status = 'approved'
    ";
    $category_stmt = $conn->prepare($category_sql);
    $category_stmt->bind_param('i', $product_id);
    $category_stmt->execute();
    $category_result = $category_stmt->get_result();
    $category_row = $category_result->fetch_assoc();

    if ($category_row) {
        $category_id = $category_row['category_id'];
    } else {
        echo "<p>Invalid Product ID or Product not approved.</p>";
        exit();
    }
}


if (!$category_id || $category_id <= 0) {
    echo "<p>Category ID is not set or invalid. Please ensure you have a valid category ID.</p>";
    exit();
}

$sql = "
    SELECT p.product_id, p.name AS product_name, p.description, p.image, p.current_price, c.name AS category_name
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE p.category_id = ? AND p.status = 'approved' AND p.product_id != ?
    ORDER BY p.created_at DESC
    LIMIT 5
";

$stmt = $conn->prepare($sql);
$stmt->bind_param('ii', $category_id, $product_id);
$stmt->execute();
$result = $stmt->get_result();
$recommended_products = $result->fetch_all(MYSQLI_ASSOC);

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recommended Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card-img-top {
            height: 200px;
            width: 100%;
            object-fit: cover;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Recommended Products</h1>
    <div class="row">
        <?php if ($recommended_products): ?>
            <?php foreach ($recommended_products as $product): ?>
                <div class="col-md-4 mb-3">
                    <div class="card">
                        <img src="<?php echo htmlspecialchars($product['image']); ?>" class="card-img-top" alt="Product Image">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($product['product_name']); ?></h5>
                            <p class="card-text"><?php echo htmlspecialchars($product['description']); ?></p>
                            <p class="card-text"><strong>Price:</strong> $<?php echo htmlspecialchars($product['current_price']); ?></p>
                            <a href="place_bids.php?product_id=<?php echo htmlspecialchars($product['product_id']); ?>" class="btn btn-primary">Place Bid</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No recommendations available.</p>
        <?php endif; ?>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
