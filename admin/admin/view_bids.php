<?php
// Include database connection
require 'db.php';

// Fetch all bids with product and user details
$query = "
    SELECT 
        b.bid_id, 
        b.bid_amount, 
        b.bid_time, 
        b.user_id AS bidder_user_id,  -- Fetch the bidder's user_id
        p.product_id,
        p.name AS product_name, 
        p.image AS product_image, 
        p.starting_price, 
        p.current_price, 
        u.name AS bidder_username,  -- Fetch the bidder's username
        (SELECT u2.name FROM bids b2 JOIN users u2 ON b2.user_id = u2.user_id WHERE b2.product_id = p.product_id ORDER BY b2.bid_amount DESC LIMIT 1) AS winner_username -- Fetch the winner's name based on the highest bid
    FROM 
        bids b
    JOIN 
        products p ON b.product_id = p.product_id  -- Join bids with products
    JOIN 
        users u ON b.user_id = u.user_id  -- Join bids with users
    ORDER BY 
        p.product_id, b.bid_time DESC
";

$result = $conn->query($query);

// Check for success message from query string
$success_message = '';
if (isset($_GET['success']) && $_GET['success'] == 'true') {
    $success_message = 'Bid added successfully!';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Bids</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            margin-top: 20px;
        }
        .img-thumbnail {
            width: 100px;
            height: auto;
            object-fit: cover;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <a href="admin_dashboard.php" class="btn btn-secondary mb-3">Go Back</a>
        <h1>View Bids</h1>

        <?php if ($success_message): ?>
            <div class="alert alert-success">
                <p><?php echo htmlspecialchars($success_message); ?></p>
            </div>
        <?php endif; ?>

        <?php if ($result->num_rows > 0): ?>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Bid ID</th>
                        <th>Product Image</th>
                        <th>Product Name</th>
                        <th>Starting Price</th>
                        <th>Current Price</th>
                        <th>Bid Amount</th>
                        <th>Bid Time</th>
                        <th>Bidder Username</th>
                        <th>Winner</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $current_product_id = null;
                    while ($row = $result->fetch_assoc()): 
                        // Only fetch the winner's name when the product ID changes
                        if ($current_product_id !== $row['product_id']) {
                            $current_product_id = $row['product_id'];
                        }

                        // Construct the image URL
                        $imageUrl = 'http://localhost/OAS/index/' . htmlspecialchars($row['product_image']);
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['bid_id']); ?></td>
                            <td>
                                <img src="<?php echo $imageUrl; ?>" class="img-thumbnail" alt="Product Image">
                            </td>
                            <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['starting_price']); ?></td>
                            <td><?php echo htmlspecialchars($row['current_price']); ?></td>
                            <td><?php echo htmlspecialchars($row['bid_amount']); ?></td>
                            <td><?php echo htmlspecialchars($row['bid_time']); ?></td>
                            <!-- Show the bidder's name for this specific bid -->
                            <td><?php echo htmlspecialchars($row['bidder_username']); ?></td>
                            <!-- Show the winner's name -->
                            <td><?php echo htmlspecialchars($row['winner_username']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No bids found.</p>
        <?php endif; ?>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
$conn->close();
?>
