<?php
session_start(); // Ensure session is started to use $_SESSION

// Database connection settings
$dsn = 'mysql:host=localhost;dbname=auction_db';
$username = 'kewal';  // Replace with your actual MySQL username
$password = '';  // Replace with your actual MySQL password
//require 'db_connection.php';
try {
    // Create a new PDO instance
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Handle connection errors
    die('Connection failed: ' . $e->getMessage());
}

// Get user_id from session or other source
$user_id = $_SESSION['user_id'];

// Retrieve the products won by the user
$query = $pdo->prepare('
    SELECT p.* 
    FROM products p 
    INNER JOIN bids b ON p.product_id = b.product_id
    WHERE b.user_id = :user_id
');
$query->execute(['user_id' => $user_id]);
$wonProducts = $query->fetchAll(PDO::FETCH_ASSOC);

if ($wonProducts) {
    // Extract features of won products
    $categories = array_column($wonProducts, 'category_id');
    $subcategories = array_column($wonProducts, 'subcategory_id');

    // Find similar products
    $query = $pdo->prepare('
        SELECT * 
        FROM products
        WHERE (category_id IN (' . implode(',', $categories) . ')
           OR subcategory_id IN (' . implode(',', $subcategories) . '))
           AND product_id NOT IN (' . implode(',', array_column($wonProducts, 'product_id')) . ')
    ');
    $query->execute();
    $recommendedProducts = $query->fetchAll(PDO::FETCH_ASSOC);

    // Display recommended products
    foreach ($recommendedProducts as $product) {
        echo '<div>';
        echo '<h3>' . htmlspecialchars($product['name']) . '</h3>';
        echo '<p>' . htmlspecialchars($product['description']) . '</p>';
        echo '<p>Price: $' . htmlspecialchars($product['current_price']) . '</p>';
        echo '</div>';
    }
} else {
    echo 'No recommendations available.';
}
?>
