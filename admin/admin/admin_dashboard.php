<?php
// session_start();
// Uncomment the lines below when session handling is needed
// if (!isset($_SESSION['id'])) {
//     header('Location: /admin/admin_login.php');
//     exit();
// }
?>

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
            background-color: #f4f6f9;
            color: #343a40;
        }

        .navbar-brand {
            font-weight: bold;
            font-size: 1.25rem;
        }

        .sidebar {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 100;
            padding: 48px 0 0;
            background-color: #343a40;
            width: 250px;
            color: white;
            transition: transform 0.3s ease;
        }

        .sidebar.hidden {
            transform: translateX(-100%);
        }

        .sidebar a {
            color: #ffffff;
        }

        .sidebar a:hover {
            background-color: #495057;
            border-radius: 0.25rem;
        }

        .main-content {
            margin-left: 250px;
            padding: 20px;
            transition: margin-left 0.3s ease;
        }

        .main-content.shift {
            margin-left: 0;
        }

        .toggle-sidebar {
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 101;
        }

        .footer {
            margin-left: 250px;
            padding: 10px;
            background-color: #343a40;
            color: #ffffff;
            position: fixed;
            bottom: 0;
            width: 100%;
            transition: margin-left 0.3s ease;
        }

        .footer.shift {
            margin-left: 0;
        }

        .sub-menu {
            display: none;
            margin-left: 15px;
        }

        .sub-menu.show {
            display: block;
        }

        h1 {
            font-weight: bold;
            margin-bottom: 20px;
        }

        #greeting {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 30px;
            color: #6c757d;
        }
    </style>
</head>
<body>
    <?php include 'db.php'; ?>

    <!-- Header -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="admin_dashboard.php">Admin Dashboard</a>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Sidebar Toggle Button -->
    <div class="toggle-sidebar">
        <button class="btn btn-primary" id="toggle-sidebar-btn">☰</button>
    </div>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="position-sticky">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link active" href="#" id="dashboard-link">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" id="categories-link">Categories</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" id="subcategories-link">Subcategories</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" id="users-link">Users</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" id="view-link">View</a>
                    <ul class="nav flex-column sub-menu" id="view-submenu">
                        <li class="nav-item">
                            <a class="nav-link" href="#" id="view-products-link">View Products</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" id="view-bids-link">View Bids</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" id="view-approved-products-link">View Approved Products</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" id="view-bidded-products-link">View Bidded Products</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" id="view-ongoing-bids-link">View Ongoing Bids</a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="main-content" id="main-content">
        <h1 id="greeting"></h1>
        <h1>Welcome to the Admin Dashboard</h1>
        
        <!-- Add the product and ongoing bid count here -->
        <div id="product-count" class="mt-3"></div>
        <div id="ongoing-bid-count" class="mt-3"></div>
        <!-- Dynamic content will be loaded here -->
    </div>

    <!-- Footer -->
    <footer class="footer" id="footer">
        <div class="container">
            <span class="text-muted">© 2024 Auction Admin.</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Sidebar toggle functionality
        document.getElementById('toggle-sidebar-btn').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('main-content');
            const footer = document.getElementById('footer');

            sidebar.classList.toggle('hidden');
            mainContent.classList.toggle('shift');
            footer.classList.toggle('shift');
        });

        // Function to load content via AJAX
        function loadContent(url) {
            fetch(url)
                .then(response => response.text())
                .then(data => {
                    document.getElementById('main-content').innerHTML = data;
                })
                .catch(error => console.error('Error loading content:', error));
        }

        // Fetch and display counts
        function fetchCounts() {
            fetch('/admin/admin/get_counts.php')  // Adjust this path as needed
                .then(response => response.json())
                .then(data => {
                    document.getElementById('product-count').innerHTML = `Total Products: ${data.totalProducts}`;
                    document.getElementById('ongoing-bid-count').innerHTML = `Ongoing Bids: ${data.ongoingBids}`;
                })
                .catch(error => console.error('Error fetching counts:', error));
        }

        // Call fetchCounts when the page loads
        fetchCounts();

        // Event listeners for sidebar links
        document.getElementById('categories-link').addEventListener('click', function(event) {
            event.preventDefault();
            loadContent('/admin/admin/manage_categories.php');
        });

        document.getElementById('subcategories-link').addEventListener('click', function(event) {
            event.preventDefault();
            loadContent('/admin/admin/manage_subcategories.php');
        });

        document.getElementById('users-link').addEventListener('click', function(event) {
            event.preventDefault();
            loadContent('/admin/admin/user.php');
        });

        document.getElementById('view-products-link').addEventListener('click', function(event) {
            event.preventDefault();
            loadContent('/admin/admin/view_products.php');
        });

        document.getElementById('view-bids-link').addEventListener('click', function(event) {
            event.preventDefault();
            loadContent('/admin/admin/view_bids.php'); 
        });

        document.getElementById('view-approved-products-link').addEventListener('click', function(event) {
            event.preventDefault();
            loadContent('/admin/admin/view_approve_product.php');
        });

        document.getElementById('view-bidded-products-link').addEventListener('click', function(event) {
            event.preventDefault();
            loadContent('/admin/admin/view_bidded_products.php');
        });

        document.getElementById('view-ongoing-bids-link').addEventListener('click', function(event) {
            event.preventDefault();
            loadContent('/admin/admin/view_ongoing_bids.php');
        });

        // Greeting function (you can customize this)
        function getGreeting() {
            const hours = new Date().getHours();
            const greeting = (hours < 12) ? "Good Morning" : (hours < 18) ? "Good Afternoon" : "Good Evening";
            document.getElementById('greeting').textContent = greeting;
        }

        // Call the greeting function
        getGreeting();
    </script>
</body>
</html>
