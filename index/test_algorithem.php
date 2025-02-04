<?php

// Include database connection
require 'db_connection.php';

// Simulate selecting a product by its ID (replace with an actual product ID from your database)
$current_product_id = 74; // Example product ID

// Fetch the selected product
$sql = "SELECT * FROM products WHERE product_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $current_product_id);
$stmt->execute();
$current_product = $stmt->get_result()->fetch_assoc();

if ($current_product) {
    // Fetch all other products to compare against
    $sql = "SELECT * FROM products 
            WHERE status = 'approved' 
            AND bidding_start_time IS NOT NULL 
            AND TIMESTAMPADD(SECOND, bidding_duration, bidding_start_time) > NOW()";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result();
    $all_products = $result->fetch_all(MYSQLI_ASSOC);

    // Calculate similarities and display results
    echo "Current Product: " . $current_product['name'] . "\n";
    echo "Recommended Products:\n";

    foreach ($all_products as $product) {
        if ($product['product_id'] !== $current_product_id) {
            $similarity = calculateSimilarity($current_product, $product);
            echo "Product: " . $product['name'] . " | Similarity: " . number_format($similarity, 4) . "\n";
        }
    }
} else {
    echo "Product not found.";
}

// Close the database connection
$conn->close();
?>
