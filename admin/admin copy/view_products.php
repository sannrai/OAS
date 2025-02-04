<?php

// session_start();

// if (!isset($_SESSION['id'])) {
//     header('Location: /admin/admin_login.php');
//     exit();
// }

// Include database connection
require 'db.php';

// Handle approval/rejection action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $product_id = $conn->real_escape_string($_POST['product_id']);
    $action = isset($_POST['action']) ? $conn->real_escape_string($_POST['action']) : null;
    $bidding_start_time = isset($_POST['bidding_start_time']) ? $conn->real_escape_string($_POST['bidding_start_time']) : null;

    if ($action) {
        if ($action === 'approved' && $bidding_start_time) {
            $current_time = date('Y-m-d H:i:s');
            
            if ($current_time > $bidding_start_time) {
                echo "<script>alert('Cannot approve the product as the bidding start time has already passed. Please update the bidding start time.');</script>";
            } else {
                // Update product status to approved
                $stmt = $conn->prepare("UPDATE products SET status = ? WHERE product_id = ?");
                $stmt->bind_param("si", $action, $product_id);

                if ($stmt->execute()) {
                    echo "<script>alert('Product approved successfully.');</script>";
                } else {
                    echo "<script>alert('Error: " . $stmt->error . "');</script>";
                }
                $stmt->close();
            }
        } elseif ($action === 'rejected') {
            // Update product status to rejected
            $stmt = $conn->prepare("UPDATE products SET status = ? WHERE product_id = ?");
            $stmt->bind_param("si", $action, $product_id);

            if ($stmt->execute()) {
                echo "<script>alert('Product rejected successfully.');</script>";
            } else {
                echo "<script>alert('Error: " . $stmt->error . "');</script>";
            }
            $stmt->close();
        }
    } elseif (isset($_POST['update_time']) && isset($_POST['new_bidding_start_time'])) {
        // Handle bidding start time update
        $new_bidding_start_time = $conn->real_escape_string($_POST['new_bidding_start_time']);

        // Update bidding start time
        $stmt = $conn->prepare("UPDATE products SET bidding_start_time = ? WHERE product_id = ?");
        $stmt->bind_param("si", $new_bidding_start_time, $product_id);

        if ($stmt->execute()) {
            echo "<script>alert('Bidding start time updated successfully.');</script>";
        } else {
            echo "<script>alert('Error: " . $stmt->error . "');</script>";
        }
        $stmt->close();
    }
}

// Fetch pending products (ordered by newest first)
$result = $conn->query("SELECT p.product_id, p.name, c.name AS category, s.name AS subcategory, p.starting_price, p.current_price, p.bidding_duration, p.bidding_start_time 
                        FROM products p
                        JOIN categories c ON p.category_id = c.id
                        JOIN subcategories s ON p.subcategory_id = s.id
                        WHERE p.status = 'pending'
                        ORDER BY p.created_at DESC");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pending Products - Admin</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .container {
            margin-top: 20px;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <a href="admin_dashboard.php" class="btn btn-secondary mb-3">Go Back</a>
</div>

<div class="container">
    <h2>Pending Products</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Product Name</th>
                <th>Category</th>
                <th>Subcategory</th>
                <th>Starting Price</th>
                <th>Current Price</th>
                <th>Bidding Duration</th>
                <th>Bidding Start Time</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['category']); ?></td>
                    <td><?php echo htmlspecialchars($row['subcategory']); ?></td>
                    <td><?php echo htmlspecialchars($row['starting_price']); ?></td>
                    <td><?php echo htmlspecialchars($row['current_price']); ?></td>
                    <td><?php echo htmlspecialchars($row['bidding_duration']); ?></td>
                    <td><?php echo htmlspecialchars($row['bidding_start_time']); ?></td>
                    <td>
                        <?php if (date('Y-m-d H:i:s') > $row['bidding_start_time']): ?>
                            <form method="POST" action="view_products.php">
                                <input type="hidden" name="product_id" value="<?php echo $row['product_id']; ?>">
                                <label for="new_bidding_start_time">Update Bidding Start Time:</label>
                                <input type="datetime-local" name="new_bidding_start_time" required>
                                <button type="submit" name="update_time" class="btn btn-warning btn-sm">Update Time</button>
                            </form>
                            <form method="POST" action="view_products.php">
                                <input type="hidden" name="product_id" value="<?php echo $row['product_id']; ?>">
                                <input type="hidden" name="bidding_start_time" value="<?php echo $row['bidding_start_time']; ?>">
                                <button type="submit" name="action" value="approved" class="btn btn-success btn-sm">Approve</button>
                                <button type="submit" name="action" value="rejected" class="btn btn-danger btn-sm">Reject</button>
                            </form>
                        <?php else: ?>
                            <form method="POST" action="view_products.php">
                                <input type="hidden" name="product_id" value="<?php echo $row['product_id']; ?>">
                                <input type="hidden" name="bidding_start_time" value="<?php echo $row['bidding_start_time']; ?>">
                                <button type="submit" name="action" value="approved" class="btn btn-success btn-sm">Approve</button>
                                <button type="submit" name="action" value="rejected" class="btn btn-danger btn-sm">Reject</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>

<?php
$conn->close();
?>
