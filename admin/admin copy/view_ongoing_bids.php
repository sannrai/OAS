<?php
session_start();
require 'db.php'; // Adjust the path based on your directory structure

// Fetch ongoing bids grouped by product
$query = "
    SELECT p.product_id, p.name AS product_name, b.bid_id, u.user_id, u.name AS user_name, b.bid_amount, b.bid_time
    FROM bids b
    INNER JOIN products p ON b.product_id = p.product_id
    INNER JOIN users u ON b.user_id = u.user_id
    WHERE p.status = 'approved' AND p.bidding_start_time <= NOW() AND (p.bidding_start_time + INTERVAL p.bidding_duration MINUTE) >= NOW()
    ORDER BY p.product_id, b.bid_time DESC
";

$result = $conn->query($query);

if (!$result) {
    die('Error: ' . $conn->error);
}

// Handle bid cancellation
if (isset($_POST['cancel_bid'])) {
    $bid_id = $_POST['bid_id'];

    // Ensure that the bid exists and belongs to an ongoing auction
    $check_query = "SELECT p.product_id FROM bids b INNER JOIN products p ON b.product_id = p.product_id WHERE b.bid_id = ? AND p.status = 'approved' AND p.bidding_start_time <= NOW() AND (p.bidding_start_time + INTERVAL p.bidding_duration MINUTE) >= NOW()";
    $stmt = $conn->prepare($check_query);
    $stmt->bind_param("i", $bid_id);
    $stmt->execute();
    $check_result = $stmt->get_result();

    if ($check_result->num_rows > 0) {
        // Cancel the bid
        $cancel_query = "DELETE FROM bids WHERE bid_id = ?";
        $stmt = $conn->prepare($cancel_query);
        $stmt->bind_param("i", $bid_id);
        if ($stmt->execute()) {
            echo '<div class="alert alert-success">Bid cancelled successfully.</div>';
        } else {
            echo '<div class="alert alert-danger">Error cancelling bid: ' . $conn->error . '</div>';
        }
    } else {
        echo '<div class="alert alert-warning">Bid cannot be cancelled as it may not be ongoing.</div>';
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Ongoing Bids</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <a href="admin_dashboard.html" class="btn btn-secondary mb-3">Go Back</a>
        <h1>View Ongoing Bids</h1>

        <?php
        $current_product_id = null;
        $first_row = true;
        ?>

        <?php if ($result->num_rows > 0): ?>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Product Name</th>
                        <th>User Name</th>
                        <th>Bid Amount</th>
                        <th>Bid Time</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <?php if ($current_product_id != $row['product_id']): ?>
                            <?php if (!$first_row): ?>
                                <tr>
                                    <td colspan="5" class="text-center">End of Product Bids</td>
                                </tr>
                            <?php endif; ?>
                            <tr>
                                <td colspan="5" class="fw-bold"><?php echo htmlspecialchars($row['product_name']); ?></td>
                            </tr>
                            <?php $current_product_id = $row['product_id']; ?>
                            <?php $first_row = false; ?>
                        <?php endif; ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['user_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['user_name']); ?></td>
                            <td>$<?php echo number_format($row['bid_amount'], 2); ?></td>
                            <td><?php echo htmlspecialchars($row['bid_time']); ?></td>
                            <td>
                                <form method="post" action="">
                                    <input type="hidden" name="bid_id" value="<?php echo htmlspecialchars($row['bid_id']); ?>">
                                    <button type="submit" name="cancel_bid" class="btn btn-danger">Cancel Bid</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No ongoing bids at the moment.</p>
        <?php endif; ?>

    </div>
</body>
</html>

<?php
$conn->close();
?>
