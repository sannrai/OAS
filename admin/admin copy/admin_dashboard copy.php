<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-size: .875rem;
        }

        .sidebar {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 100;
            padding: 48px 0 0;
            background-color: #f8f9fa;
            width: 250px;
        }

        .main-content {
            margin-left: 250px;
            padding: 20px;
        }

        .nav-link.active {
            font-weight: bold;
            color: #007bff;
        }

        .footer {
            margin-left: 250px;
            padding: 10px;
            background-color: #f8f9fa;
            position: fixed;
            bottom: 0;
            width: 100%;
        }

        .sub-menu {
            display: none;
            margin-left: 15px;
        }

        .sub-menu.show {
            display: block;
        }
    </style>
</head>
<body>
    <?php include 'db.php'; ?>

    <!-- Header -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="admin_dashboard.php">Auction Admin</a>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="position-sticky">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link active" href="admin_dashboard.php">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="categories-link">Categories</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="subcategories-link">Subcategories</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="user.php">Users</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="view-link">View</a>
                    <ul class="nav flex-column sub-menu" id="view-submenu">
                        <li class="nav-item">
                            <a class="nav-link" href="view_products.php">View Products</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="view_bids.php">View Bids</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="view_approve_product.php">View Approved Products</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="view_bidded_products.php">View Bidded Products</a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="main-content">
        <h1>Welcome to the Admin Dashboard</h1>
        <!-- Content will go here -->
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <span class="text-muted">© 2024 Auction Admin.</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('categories-link').addEventListener('click', function() {
            window.location.href = '/admin/categories.php';
        });

        document.getElementById('subcategories-link').addEventListener('click', function() {
            window.location.href = '/admin/subcategories.php';
        });

        document.getElementById('view-link').addEventListener('click', function() {
            const submenu = document.getElementById('view-submenu');
            submenu.classList.toggle('show');
        });
    </script>
</body>
</html>
