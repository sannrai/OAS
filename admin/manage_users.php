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
$users = [];
$user_to_edit = null;

// Handle form submission for updating user status
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['user_id'])) {
    $user_id = $_POST['user_id'];
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    $stmt = $conn->prepare("UPDATE users SET is_active = ? WHERE user_id = ?");
    $stmt->bind_param("ii", $is_active, $user_id);
    if ($stmt->execute()) {
        $message = 'User status updated successfully!';
    } else {
        $message = 'Error updating user status: ' . $conn->error;
    }
    $stmt->close();
}

// Handle user deletion
if (isset($_GET['delete'])) {
    $user_id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    if ($stmt->execute()) {
        $message = 'User deleted successfully!';
    } else {
        $message = 'Error deleting user: ' . $conn->error;
    }
    $stmt->close();
}

// Handle user edit
if (isset($_GET['edit'])) {
    $user_id = $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user_to_edit = $result->fetch_assoc();
    $stmt->close();
}

// Fetch users from the database
$result = $conn->query("SELECT * FROM users");
if ($result) {
    $users = $result->fetch_all(MYSQLI_ASSOC);
} else {
    $message = 'Error fetching users: ' . $conn->error;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <a href="admin_dashboard.php" class="btn btn-secondary mb-3">Go Back</a>
</div>
<div class="container mt-5">
    <h1>Manage Users</h1>

    <?php if ($message): ?>
        <div class="alert alert-info">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <!-- Edit User Form -->
    <?php if ($user_to_edit): ?>
        <h2>Edit User</h2>
        <form action="update_user.php" method="post">
            <input type="hidden" name="user_id" value="<?php echo $user_to_edit['user_id']; ?>">
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($user_to_edit['name']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($user_to_edit['email']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label">Phone</label>
                <input type="text" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($user_to_edit['phone']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="address" class="form-label">Address</label>
                <input type="text" class="form-control" id="address" name="address" value="<?php echo htmlspecialchars($user_to_edit['address']); ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Update User</button>
            <a href="manage_users.php" class="btn btn-secondary">Cancel</a>
        </form>
    <?php endif; ?>

    <!-- List of Users -->
    <h2 class="mt-5">User List</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
            <tr>
                <td><?php echo htmlspecialchars($user['name']); ?></td>
                <td><?php echo htmlspecialchars($user['email']); ?></td>
                <td><?php echo htmlspecialchars($user['phone']); ?></td>
                <td><?php echo htmlspecialchars($user['address']); ?></td>
                <td><?php echo $user['is_active'] ? 'Active' : 'Inactive'; ?></td>
                <td>
                    <form action="manage_users.php" method="post" class="d-inline-block">
                        <input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">
                        <input type="checkbox" name="is_active" <?php echo $user['is_active'] ? 'checked' : ''; ?> onchange="this.form.submit()">
                    </form>
                    <a href="manage_users.php?edit=<?php echo $user['user_id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="manage_users.php?delete=<?php echo $user['user_id']; ?>" class="btn btn-danger btn-sm">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
