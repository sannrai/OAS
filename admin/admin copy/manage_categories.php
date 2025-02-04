<?php
// Initialize message
$message = '';

// Database connection
$mysqli = new mysqli("localhost", "root", "", "auction_db");

// Check connection
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Handle form submissions for adding and editing categories
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['category_name'])) {
        $category_name = htmlspecialchars($_POST['category_name']);
        $category_id = isset($_POST['category_id']) ? intval($_POST['category_id']) : 0;

        if ($category_id) {
            // Update category
            $stmt = $mysqli->prepare("UPDATE categories SET name = ? WHERE id = ?");
            $stmt->bind_param("si", $category_name, $category_id);
        } else {
            // Add new category
            $stmt = $mysqli->prepare("INSERT INTO categories (name) VALUES (?)");
            $stmt->bind_param("s", $category_name);
        }

        if ($stmt->execute()) {
            $message = $category_id ? 'Category updated successfully!' : 'Category added successfully!';
        } else {
            $message = 'Error: ' . $stmt->error;
        }
        $stmt->close();
    }
}

// Handle deletion
if (isset($_GET['delete_category'])) {
    $category_id = intval($_GET['delete_category']);
    // Delete category
    $stmt = $mysqli->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->bind_param("i", $category_id);

    if ($stmt->execute()) {
        $message = 'Category deleted successfully!';
    } else {
        $message = 'Error: ' . $stmt->error;
    }
    $stmt->close();
}

// Fetch categories from the database
$categories = [];
$result = $mysqli->query("SELECT id, name FROM categories");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $categories[] = $row;
    }
} else {
    die("Error fetching categories: " . $mysqli->error);
}

// Close the database connection
$mysqli->close();

// Handle edit action
$editCategoryId = isset($_GET['edit_category']) ? intval($_GET['edit_category']) : null;
$categoryToEdit = null;

if ($editCategoryId) {
    // Fetch category details for editing
    $mysqli = new mysqli("localhost", "root", "", "auction_db");
    $stmt = $mysqli->prepare("SELECT id, name FROM categories WHERE id = ?");
    $stmt->bind_param("i", $editCategoryId);
    $stmt->execute();
    $stmt->bind_result($id, $name);
    if ($stmt->fetch()) {
        $categoryToEdit = ['id' => $id, 'name' => $name];
    }
    $stmt->close();
    $mysqli->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <a href="admin_dashboard.php" class="btn btn-secondary mb-3">Go Back</a>
    <title>Manage Categories</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h1>Manage Categories</h1>

    <?php if ($message): ?>
        <div class="alert alert-info">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <!-- Add/Edit Category Form -->
    <form action="manage_categories.php" method="post">
        <div class="mb-3">
            <label for="categoryName" class="form-label">Category Name</label>
            <input type="text" class="form-control" id="categoryName" name="category_name" required value="<?php echo $categoryToEdit ? htmlspecialchars($categoryToEdit['name']) : ''; ?>">
            <input type="hidden" name="category_id" value="<?php echo $categoryToEdit ? $categoryToEdit['id'] : ''; ?>">
        </div>
        <button type="submit" class="btn btn-primary"><?php echo $categoryToEdit ? 'Update Category' : 'Add Category'; ?></button>
    </form>

    <hr>

    <!-- List of Categories -->
    <h2>Categories</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categories as $row): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td>
                    <a href="manage_categories.php?edit_category=<?php echo $row['id']; ?>" class="btn btn-info btn-sm">Edit</a>
                    <a href="manage_categories.php?delete_category=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this category?');">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
