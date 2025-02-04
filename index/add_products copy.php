<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: /user/login.php');
    exit();
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Include database connection
    require 'db_connection.php';

    // Validate form inputs
    $name = trim($_POST['name']);
    $category_id = $_POST['category_id'];
    $subcategory_id = $_POST['subcategory_id'];
    $starting_price = $_POST['starting_price'];
    $current_price = $_POST['current_price'];
    $description = trim($_POST['description']);
    $bidding_duration = $_POST['bidding_duration'];
    $bidding_start_time = $_POST['bidding_start_time'];
    $creation_date = $_POST['creation_date'];
    $place_of_origin = trim($_POST['place_of_origin']);
    $artist_name = trim($_POST['artist_name']);
    $product_condition = trim($_POST['product_condition']);
    $consent = isset($_POST['consent']) ? 1 : 0;  // Checkbox handling

    if (empty($name) || empty($category_id) || empty($subcategory_id) || empty($starting_price) || empty($current_price) || empty($description) || empty($bidding_duration) || empty($bidding_start_time)) {
        $errors[] = 'All required fields must be filled.';
    }

    if (!is_numeric($starting_price) || !is_numeric($current_price) || !is_numeric($bidding_duration)) {
        $errors[] = 'Starting price, current price, and bidding duration must be numeric.';
    }

    if ($starting_price <= 0 || $current_price <= 0 || $bidding_duration <= 0) {
        $errors[] = 'Prices and bidding duration must be greater than zero.';
    }

    // Handle file upload
    $target_dir = "uploads/";
    $image_name = basename($_FILES["image"]["name"]);
    $target_file = $target_dir . time() . '_' . $image_name;
    $upload_ok = 1;
    $image_file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    if ($_FILES["image"]["size"] > 500000) {
        $errors[] = "Sorry, your file is too large.";
        $upload_ok = 0;
    }

    if ($image_file_type != "jpg" && $image_file_type != "png" && $image_file_type != "jpeg" && $image_file_type != "gif") {
        $errors[] = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        $upload_ok = 0;
    }

    $check = getimagesize($_FILES["image"]["tmp_name"]);
    if ($check === false) {
        $errors[] = "File is not an image.";
        $upload_ok = 0;
    }

    if ($upload_ok && empty($errors)) {
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $stmt = $conn->prepare("
                INSERT INTO products 
                (name, category_id, subcategory_id, starting_price, current_price, image, description, status, user_id, bidding_duration, bidding_start_time, created_at, place_of_origin, artist_name, product_condition, consent) 
                VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            
            // Bind parameters: s = string, i = integer, d = double, b = blob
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
                echo "Product added successfully.";
            } else {
                $errors[] = "Error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $errors[] = "Sorry, there was an error uploading your file.";
        }
    }
    $conn->close();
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
                            <?php
                            require 'db_connection.php';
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
                            <?php
                            $result = $conn->query("SELECT id, name FROM subcategories");
                            while ($row = $result->fetch_assoc()) {
                                echo "<option value=\"{$row['id']}\">{$row['name']}</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <!-- Starting Price -->
                    <div class="form-group col-md-6">
                        <label for="starting_price">Starting Price</label>
                        <input type="number" step="0.01" class="form-control" id="starting_price" name="starting_price" required>
                    </div>
                </div>

                <div class="form-row">
                    <!-- Current Price -->
                    <div class="form-group col-md-6">
                        <label for="current_price">Current Price</label>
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
                    <label for="bidding_duration">Bidding Duration (seconds)</label>
                    <input type="number" class="form-control" id="bidding_duration" name="bidding_duration" required>
                </div>

                <!-- Bidding Start Time -->
                <div class="form-group">
                    <label for="bidding_start_time">Bidding Start Time</label>
                    <input type="datetime-local" class="form-control" id="bidding_start_time" name="bidding_start_time" required>
                </div>
            </div>

            <div class="form-section">
                <h4>Product Information</h4>
                <!-- Creation Date -->
                <div class="form-group">
                <label for="creation_date" class="form-label">Creation Date</label>
                <input type="date" class="form-control" id="creation_date" name="creation_date" required>
            </div>

                <!-- Place of Origin -->
                <div class="form-group">
                    <label for="place_of_origin">Place of Origin</label>
                    <input type="text" class="form-control" id="place_of_origin" name="place_of_origin">
                </div>

                <!-- Artist Name -->
                <div class="form-group">
                    <label for="artist_name">Artist Name</label>
                    <input type="text" class="form-control" id="artist_name" name="artist_name">
                </div>

                <div class="form-group">
                <label for="product_condition" class="form-label">Product Condition</label>
                <select class="form-select" id="product_condition" name="product_condition" required>
                    <option value="new">New</option>
                    <option value="old">Old</option>
                    <option value="used">Used</option>
                </select>
            </div>
            </div>

            <!-- Consent Checkbox -->
            <div class="form-group">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="consent" name="consent">
                    <label class="form-check-label" for="consent">
                        I agree to the terms and conditions
                    </label>
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn btn-primary">Add Product</button>
        </form>
    </div>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
