<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Include database connection
require 'db.php';

// Handle approval/rejection/pending action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $product_id = $conn->real_escape_string($_POST['product_id']);
    $action = $conn->real_escape_string($_POST['action']);

    $stmt = $conn->prepare("UPDATE products SET status = ? WHERE product_id = ?");
    $stmt->bind_param("si", $action, $product_id);

    if ($stmt->execute()) {
        echo "Product status updated successfully.";
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}

// Fetch all products
$result = $conn->query("SELECT p.product_id, p.name, p.image, c.name AS category, s.name AS subcategory, p.starting_price, p.current_price, p.status, p.bidding_duration, p.bidding_start_time 
                        FROM products p
                        JOIN categories c ON p.category_id = c.id
                        JOIN subcategories s ON p.subcategory_id = s.id");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products - Admin</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .container {
            margin-top: 20px;
        }
        .badge-approved {
            background-color: #28a745;
            color: white;
        }
        .badge-pending {
            background-color: #ffc107;
            color: white;
        }
        .badge-rejected {
            background-color: #dc3545;
            color: white;
        }
        .product-image {
            width: 100px;
            height: auto;
            object-fit: cover;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <a href="admin_dashboard.php" class="btn btn-secondary mb-3">Go Back</a>
</div>

<div class="container">
    <h2>Manage Products</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Product ID</th>
                <th>Product Image</th>
                <th>Product Name</th>
                <th>Category</th>
                <th>Subcategory</th>
                <th>Starting Price</th>
                <th>Current Price</th>
                <th>Bidding Duration</th>
                <th>Bidding Start Time</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['product_id']); ?></td>
                    <td>


                    
    <?php 
    // Base path to the uploads folder
    $baseImagePath = '../index/uploads/';

    // Get the image name from the database
    $imageName = htmlspecialchars($row['image']);

    // Check if the image name includes 'uploads/' and correct it
    if (strpos($imageName, 'uploads/') !== false) {
        // If it does, remove 'uploads/' from the name
        $imageName = str_replace('uploads/', '', $imageName);
    }

    // Construct the full image path
    $imagePath = $baseImagePath . $imageName;

    // Print the image path for debugging
    echo "Image Path: " . $imagePath . "<br>";

    // Check if the file exists and display the image
    if (file_exists($imagePath)) {
        echo '<img src="' . htmlspecialchars($imagePath) . '" class="product-image" alt="Product Image">';
        echo "Generated HTML: <img src='" . htmlspecialchars($imagePath) . "' class='product-image' alt='Product Image'>";
          } else {
        // If the file doesn't exist, show fallback
        echo '<img src="fallback.jpg" class="product-image" alt="No Image Available">';
    }
    ?>
</td>



                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['category']); ?></td>
                    <td><?php echo htmlspecialchars($row['subcategory']); ?></td>
                    <td><?php echo htmlspecialchars($row['starting_price']); ?></td>
                    <td><?php echo htmlspecialchars($row['current_price']); ?></td>
                    <td><?php echo htmlspecialchars($row['bidding_duration']); ?></td>
                    <td><?php echo htmlspecialchars($row['bidding_start_time']); ?></td>
                    <td>
                        <?php if ($row['status'] === 'approved'): ?>
                            <span class="badge badge-approved">Approved</span>
                        <?php elseif ($row['status'] === 'pending'): ?>
                            <span class="badge badge-pending">Pending</span>
                        <?php else: ?>
                            <span class="badge badge-rejected">Rejected</span>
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
