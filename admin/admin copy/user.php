<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "auction_db";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = '';
$users = [];

// Handle form submission for adding/updating users
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $userName = $_POST['name'];
    $userId = $_POST['id'];

    if (empty($userId)) {
        // Add new user
        $stmt = $conn->prepare("INSERT INTO users (name) VALUES (?)");
        $stmt->bind_param("s", $userName);
        if ($stmt->execute()) {
            $message = 'User added successfully!';
        } else {
            $message = 'Error adding user: ' . $conn->error;
        }
        $stmt->close();
    } else {
        // Update existing user
        $stmt = $conn->prepare("UPDATE users SET name = ? WHERE user_id = ?");
        $stmt->bind_param("si", $userName, $userId);
        if ($stmt->execute()) {
            $message = 'User updated successfully!';
        } else {
            $message = 'Error updating user: ' . $conn->error;
        }
        $stmt->close();
    }
}

// Handle user deletion
if (isset($_GET['delete'])) {
    $userId = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $userId);
    if ($stmt->execute()) {
        $message = 'User deleted successfully!';
    } else {
        $message = 'Error deleting user: ' . $conn->error;
    }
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
    <?php if ($message): ?>
        <div class="alert alert-info">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <h2>Add/Edit User</h2>
    <form id="userForm" method="POST">
        <input type="hidden" id="userId" name="id" value="">
        <div class="mb-3">
            <label for="userName" class="form-label">Name</label>
            <input type="text" class="form-control" id="userName" name="name" required>
        </div>
        <button type="submit" class="btn btn-primary">Save User</button>
        <button type="button" class="btn btn-secondary" id="cancelUserEdit">Cancel</button>
    </form>

    <hr>

    <h2>Users</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $row): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td>
                    <button class="btn btn-info btn-sm edit-user" 
                            data-id="<?php echo $row['user_id']; ?>" 
                            data-name="<?php echo htmlspecialchars($row['name']); ?>">Edit</button>
                    <a href="?delete=<?php echo $row['user_id']; ?>" class="btn btn-danger btn-sm">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll('.edit-user').forEach(button => {
        button.addEventListener('click', function() {
            document.getElementById('userName').value = this.dataset.name; // Populate name
            document.getElementById('userId').value = this.dataset.id; // Populate user ID
            document.getElementById('userForm').scrollIntoView(); // Scroll to form for better UX
        });
    });

    document.getElementById('cancelUserEdit').addEventListener('click', function() {
        document.getElementById('userForm').reset(); // Reset form
        document.getElementById('userId').value = ''; // Clear user ID
    });
});
</script>
</body>
</html>
