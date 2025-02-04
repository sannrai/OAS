<?php
session_start();
require 'db.php'; 

$query = "
    SELECT p.product_id, p.name, p.description, p.current_price, p.image, p.bidding_start_time, p.bidding_duration, MAX(b.bid_amount) as bid_amount
    FROM products p
    INNER JOIN bids b ON p.product_id = b.product_id
    WHERE p.status = 'approved'
    GROUP BY p.product_id
    ORDER BY p.bidding_start_time DESC
";

$result = $conn->query($query);

if (!$result) {
    die('Error: ' . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Bidded Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .product-card {
            margin-bottom: 20px;
        }
        .product-card img {
            width: 100%;
            height: auto;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <a href="admin_dashboard.php" class="btn btn-secondary mb-3">Go Back</a>
        <h1>View Bidded Products</h1>

        <?php if ($result->num_rows > 0): ?>
            <div class="row">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="col-md-4">
                        <div class="card product-card">
                            <!-- Use the provided path to display the image -->
                            <img src="<?php echo 'http://localhost/OAS/index/' . htmlspecialchars($row['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($row['name']); ?>" 
                                 class="product-image">

                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($row['name']); ?></h5>
                                <p class="card-text"><?php echo htmlspecialchars($row['description']); ?></p>
                                <p class="card-text"><strong>Current Price:</strong> $<?php echo number_format($row['current_price'], 2); ?></p>
                                <p class="card-text"><strong>Highest Bid Amount:</strong> $<?php echo number_format($row['bid_amount'], 2); ?></p>
                                <p class="card-text"><strong>Bidding Start Time:</strong> <?php echo htmlspecialchars($row['bidding_start_time']); ?></p>
                                <p class="card-text"><strong>Bidding Duration:</strong> <?php echo htmlspecialchars($row['bidding_duration']); ?> minutes</p>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p>No products have been bidded on yet.</p>
        <?php endif; ?>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
$conn->close();
?>
