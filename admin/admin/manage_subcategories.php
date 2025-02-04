<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "auction_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize variables
$message = '';
$categories = [];
$subcategories = [];

// Handle form submission for adding/editing subcategories
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $subcategoryName = $_POST['name'];
    $subcategoryId = $_POST['id'];
    $categoryId = $_POST['category_id'] ?: null;
    $newCategoryName = $_POST['new_category'] ?: null;

    // Check if a new category name was provided
    if ($newCategoryName) {
        $stmt = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
        $stmt->bind_param("s", $newCategoryName);
        if ($stmt->execute()) {
            $categoryId = $conn->insert_id;
        } else {
            $message = 'Error adding new category: ' . $conn->error;
        }
        $stmt->close();
    }

    if (empty($subcategoryId)) {
        // Add new subcategory
        $stmt = $conn->prepare("INSERT INTO subcategories (name, category_id) VALUES (?, ?)");
        $stmt->bind_param("si", $subcategoryName, $categoryId);
        if ($stmt->execute()) {
            $message = 'Subcategory added successfully!';
        } else {
            $message = 'Error adding subcategory: ' . $conn->error;
        }
        $stmt->close();
    } else {
        // Edit existing subcategory
        $stmt = $conn->prepare("UPDATE subcategories SET name = ?, category_id = ? WHERE id = ?");
        $stmt->bind_param("sii", $subcategoryName, $categoryId, $subcategoryId);
        if ($stmt->execute()) {
            $message = 'Subcategory updated successfully!';
        } else {
            $message = 'Error updating subcategory: ' . $conn->error;
        }
        $stmt->close();
    }
}

// Handle subcategory deletion
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM subcategories WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $message = 'Subcategory deleted successfully!';
    } else {
        $message = 'Error deleting subcategory: ' . $conn->error;
    }
    $stmt->close();
}

// Fetch categories from the database
$result = $conn->query("SELECT * FROM categories");
if ($result) {
    $categories = $result->fetch_all(MYSQLI_ASSOC);
} else {
    $message = 'Error fetching categories: ' . $conn->error;
}

// Fetch subcategories from the database
$result = $conn->query("SELECT subcategories.*, categories.name AS category_name FROM subcategories JOIN categories ON subcategories.category_id = categories.id");
if ($result) {
    $subcategories = $result->fetch_all(MYSQLI_ASSOC);
} else {
    $message = 'Error fetching subcategories: ' . $conn->error;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Subcategories</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    
<div class="container mt-5">
    <a href="admin_dashboard.php" class="btn btn-secondary mb-3">Go Back</a>
    <h1>Manage Subcategories</h1>

    <?php if ($message): ?>
        <div class="alert alert-info">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <!-- Add / Edit Subcategory Form -->
    <form id="subcategoryForm" action="manage_subcategories.php" method="post">
        <div class="mb-3">
            <label for="subcategoryName" class="form-label">Subcategory Name</label>
            <input type="text" class="form-control" id="subcategoryName" name="name" required>
            <input type="hidden" id="subcategoryId" name="id">
        </div>
        <div class="mb-3">
            <label for="categorySelect" class="form-label">Choose Category</label>
            <select class="form-select" id="categorySelect" name="category_id">
                <option value="">Select a Category</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="newCategory" class="form-label">Or Add New Category</label>
            <input type="text" class="form-control" id="newCategory" name="new_category" placeholder="Enter new category">
        </div>
        <button type="submit" class="btn btn-primary">Save</button>
        <button type="button" class="btn btn-secondary" id="cancelEdit">Cancel</button>
    </form>

    <hr>

    <!-- List of Subcategories -->
    <h2>Subcategories</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Subcategory Name</th>
                <th>Category</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($subcategories as $row): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['category_name']); ?></td>
                <td>
                    <button class="btn btn-info btn-sm edit-subcategory" data-id="<?php echo $row['id']; ?>" data-name="<?php echo htmlspecialchars($row['name']); ?>" data-category="<?php echo $row['category_id']; ?>">Edit</button>
                    <a href="manage_subcategories.php?delete=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this subcategory?');">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script>
// JavaScript to handle the Edit action and form resetting
document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll('.edit-subcategory').forEach(button => {
        button.addEventListener('click', function() {
            document.getElementById('subcategoryName').value = this.dataset.name;
            document.getElementById('subcategoryId').value = this.dataset.id;
            document.getElementById('categorySelect').value = this.dataset.category; // Set category value
        });
    });

    document.getElementById('cancelEdit').addEventListener('click', function() {
        document.getElementById('subcategoryForm').reset();
        document.getElementById('subcategoryId').value = '';
        document.getElementById('categorySelect').value = ''; // Reset category selection
    });
});
</script>
</body>
</html>
