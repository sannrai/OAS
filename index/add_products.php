<?php
session_start();

// Include database connection
require 'db_connection.php';

// Handle form submission and AJAX request
$errors = [];
$success_message = ''; 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] == 'get_subcategories') {
        // Handle AJAX request to fetch subcategories
        $category_id = $_POST['category_id'];
        $stmt = $conn->prepare("SELECT id, name FROM subcategories WHERE category_id = ?");
        $stmt->bind_param("i", $category_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        header('Content-Type: text/html');
        echo '<option value="">Select Subcategory</option>';
        while ($row = $result->fetch_assoc()) {
            echo '<option value="' . $row['id'] . '">' . $row['name'] . '</option>';
        }

        $stmt->close();
        $conn->close();
        exit();
    }

    // Form submission handling
    $name = $_POST['name'] ?? '';
    $category_id = $_POST['category_id'] ?? '';
    $subcategory_id = $_POST['subcategory_id'] ?? '';
    $starting_price = $_POST['starting_price'] ?? '';
    $current_price = $_POST['current_price'] ?? '';
    $description = $_POST['description'] ?? '';
    $bidding_duration = $_POST['bidding_duration'] ?? '';
    $bidding_start_time = $_POST['bidding_start_time'] ?? '';
    $creation_date = $_POST['creation_date'] ?? '';
    $place_of_origin = $_POST['place_of_origin'] ?? '';
    $artist_name = $_POST['artist_name'] ?? '';
    $product_condition = $_POST['product_condition'] ?? '';
    $consent = isset($_POST['consent']) ? 1 : 0;

    // Validate bidding start time (it should not be in the past)
    $current_time = date("Y-m-d\TH:i"); // Gets the current datetime in the HTML datetime-local format
    if ($bidding_start_time < $current_time) {
        $errors[] = "Bidding start time cannot be in the past.";
    }

    // Handle file upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($_FILES["image"]["name"]);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Check file size
        if ($_FILES["image"]["size"] > 500000) {
            $errors[] = "Sorry, your file is too large.";
        }

        // Allow certain file formats
        if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
            $errors[] = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        }

        if (empty($errors)) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                // File uploaded successfully
            } else {
                $errors[] = "Sorry, there was an error uploading your file.";
            }
        }
    } else {
        $errors[] = "Image is required.";
    }

    // Insert product into database
    if (empty($errors)) {
        $stmt = $conn->prepare("
            INSERT INTO products 
            (name, category_id, subcategory_id, starting_price, current_price, image, description, status, user_id, bidding_duration, bidding_start_time, created_at, place_of_origin, artist_name, product_condition, consent) 
            VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->bind_param(
            "siidsssssssssii",
            $name,
            $category_id,
            $subcategory_id,
            $starting_price,
            $current_price,
            $target_file,
            $description,
            $_SESSION['user_id'],
            $bidding_duration,
            $bidding_start_time,
            $creation_date,
            $place_of_origin,
            $artist_name,
            $product_condition,
            $consent
        );
        
        if ($stmt->execute()) {
            $success_message = "Product added successfully."; // Set success message
        } else {
            $errors[] = "Error: " . $stmt->error;
        }
        $stmt->close();
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product - Online Auction System</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .container {
            margin-top: 20px;
        }
        .form-section {
            margin-bottom: 20px;
        }
        .form-section h4 {
            margin-bottom: 15px;
        }
        .form-control:invalid {
            border-color: #dc3545;
        }
        .form-control:valid {
            border-color: #28a745;
        }
        .form-control-sm {
            width: 100%;
        }

        /* Blur effect for past dates */
        .blur-effect {
            filter: blur(2px);
            pointer-events: none;
        }
    </style>
</head>
<body>

    <?php include 'navbar.php'; ?>
    
    <div class="container">
        <h2>Add Product</h2>
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $error): ?>
                    <p><?php echo htmlspecialchars($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success">
                <p><?php echo htmlspecialchars($success_message); ?></p>
            </div>
        <?php endif; ?>
        <form action="add_products.php" method="POST" enctype="multipart/form-data">
            <div class="form-section">
                <h4>Product Details</h4>
                <div class="form-row">
                    <!-- Product Name -->
                    <div class="form-group col-md-6">
                        <label for="name">Product Name</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>

                    <!-- Category -->
                    <div class="form-group col-md-6">
                        <label for="category">Category</label>
                        <select id="category" name="category_id" class="form-control" required>
                            <option value="">Select Category</option>
                            <?php
                            $result = $conn->query("SELECT id, name FROM categories");
                            while ($row = $result->fetch_assoc()) {
                                echo "<option value=\"{$row['id']}\">{$row['name']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>
                
                <div class="form-row">
                    <!-- Subcategory -->
                    <div class="form-group col-md-6">
                        <label for="subcategory">Subcategory</label>
                        <select id="subcategory" name="subcategory_id" class="form-control" required>
                            <option value="">Select Subcategory</option>
                        </select>
                    </div>

                    <!-- Starting Price -->
                    <div class="form-group col-md-6">
                        <label for="starting_price">Starting Price (Rs.)</label>
                        <input type="number" step="0.01" class="form-control" id="starting_price" name="starting_price" required>
                    </div>
                </div>

                <div class="form-row">
                    <!-- Current Price -->
                    <div class="form-group col-md-6">
                        <label for="current_price">Current Price (Rs.)</label>
                        <input type="number" step="0.01" class="form-control" id="current_price" name="current_price" required>
                    </div>

                    <!-- Product Image -->
                    <div class="form-group col-md-6">
                        <label for="image">Product Image</label>
                        <input type="file" class="form-control-file" id="image" name="image" accept="image/*" required>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h4>Additional Details</h4>
                <!-- Description -->
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="4" required></textarea>
                </div>

                <!-- Bidding Duration -->
                <div class="form-group">
                    <label for="bidding_duration">Bidding Duration (in seconds)</label>
                    <input type="number" class="form-control" id="bidding_duration" name="bidding_duration" required>
                </div>

                <!-- Bidding Start Time -->
                <div class="form-group">
                    <label for="bidding_start_time">Bidding Start Time</label>
                    <input type="datetime-local" class="form-control" id="bidding_start_time" name="bidding_start_time" required>
                </div>
            </div>

            <div class="form-section">
                <h4>Verification Details</h4>
                <!-- Additional Details -->
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="creation_date">Manufacturing Date</label>
                        <input type="date" class="form-control" id="creation_date" name="creation_date" required>
                    </div>

                    <div class="form-group col-md-6">
                        <label for="place_of_origin">Place of Origin</label>
                        <input type="text" class="form-control" id="place_of_origin" name="place_of_origin" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="artist_name">Artist/Manufacturer Name</label>
                        <input type="text" class="form-control" id="artist_name" name="artist_name" required>
                    </div>

                    <!-- Product Condition -->
                    <div class="form-group col-md-6">
                        <label for="product_condition">Product Condition</label>
                        <select id="product_condition" name="product_condition" class="form-control" required>
                            <option value="Best">Best</option>
                            <option value="Good">Good</option>
                            <option value="Excellent">Excellent</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Consent Checkbox -->
            <div class="form-group">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="consent" name="consent" required>
                    <label class="form-check-label" for="consent">I consent to add this product for auction</label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Add Product</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script>
        $(document).ready(function() {
            // Disable past dates for bidding start time
            var now = new Date();
            var year = now.getFullYear();
            var month = ('0' + (now.getMonth() + 1)).slice(-2);
            var day = ('0' + now.getDate()).slice(-2);
            var hour = ('0' + now.getHours()).slice(-2);
            var minute = ('0' + now.getMinutes()).slice(-2);

            var currentDateTime = year + '-' + month + '-' + day + 'T' + hour + ':' + minute;
            $('#bidding_start_time').attr('min', currentDateTime);

            // Add blur effect for past date attempts
            // $('#bidding_start_time').on('blur', function() {
            //     if (this.value < currentDateTime) {
            //         $(this).addClass('blur-effect');
            //     } else {
            //         $(this).removeClass('blur-effect');
            //     }
            // });

            // Fetch subcategories when a category is selected
            $('#category').change(function() {
                var categoryId = $(this).val();
                $.post('add_products.php', { action: 'get_subcategories', category_id: categoryId }, function(data) {
                    $('#subcategory').html(data);
                });
            });
        });
    </script>
    
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script>
        $(document).ready(function() {
            // Fetch subcategories when category changes
            $('#category').on('change', function() {
                var categoryId = $(this).val();
                if (categoryId) {
                    $.ajax({
                        type: 'POST',
                        url: 'add_products.php',
                        data: { action: 'get_subcategories', category_id: categoryId },
                        success: function(response) {
                            $('#subcategory').html(response);
                        }
                    });
                }
            });
        });
    </script>
</body>
</html>
