<?php

// Include database connection
require 'db_connection.php';

// Function to create a feature vector from a product
function createFeatureVector($product) {
    return [
        'category_id' => (int)$product['category_id'],
        'subcategory_id' => (int)$product['subcategory_id'],
        'artist_name' => crc32($product['artist_name']), // Convert string to a numeric hash
        'created_at' => (int)date('Y', strtotime($product['created_at'])), // Convert to year
        'place_of_origin' => crc32($product['place_of_origin']), // Convert string to a numeric hash
        'product_condition' => crc32($product['product_condition']), // Convert string to a numeric hash
        'current_price' => (float)$product['current_price']
    ];
}

// Function to calculate the dot product similarity between two products
function calculateDotProductSimilarity($vector1, $vector2) {
    $dotProduct = 0;

    foreach ($vector1 as $key => $value) {
        $dotProduct += $value * $vector2[$key];
    }

    return $dotProduct;
}

// Function to calculate the Euclidean norm of a vector
function calculateEuclideanNorm($vector) {
    $sum = 0;

    foreach ($vector as $value) {
        $sum += $value * $value;
    }

    return sqrt($sum);
}

// Function to calculate similarity between two products using Dot Product and Euclidean Norm
function calculateSimilarity($product1, $product2) {
    $vector1 = createFeatureVector($product1);
    $vector2 = createFeatureVector($product2);

    // Calculate dot product
    $dotProduct = calculateDotProductSimilarity($vector1, $vector2);

    // Calculate Euclidean norms
    $norm1 = calculateEuclideanNorm($vector1);
    $norm2 = calculateEuclideanNorm($vector2);

    // Calculate Euclidean Distance
    $euclideanDistance = sqrt(array_sum(array_map(function($v1, $v2) {
        return ($v1 - $v2) * ($v1 - $v2);
    }, $vector1, $vector2)));

    // Return combined similarity score
    $similarity = 0.7 * ($dotProduct / ($norm1 * $norm2)) + 0.3 * (1 / (1 + $euclideanDistance));

    return $similarity;
}

// Get the current product ID from the query string
$current_product_id = isset($_GET['product_id']) ? (int)$_GET['product_id'] : 0;

// Fetch the current product details
$sql = "SELECT * FROM products WHERE product_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $current_product_id);
$stmt->execute();
$current_product = $stmt->get_result()->fetch_assoc();

if (!$current_product) {
    echo "Product not found!";
    exit;
}

// Fetch all approved products with active auctions, excluding the current product
$sql = "SELECT * FROM products 
        WHERE status = 'approved' 
        AND product_id != ? 
        AND bidding_start_time IS NOT NULL 
        AND TIMESTAMPADD(SECOND, bidding_duration, bidding_start_time) > NOW()";

$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $current_product_id);
$stmt->execute();
$result = $stmt->get_result();
$all_products = $result->fetch_all(MYSQLI_ASSOC);

// Calculate similarity for each product
$recommended_products = [];
foreach ($all_products as $product) {
    // Calculate similarity and proceed with recommendation
    $similarity = calculateSimilarity($current_product, $product);
    $recommended_products[] = ['product' => $product, 'similarity' => $similarity];
}

// Sort products by similarity
usort($recommended_products, function ($a, $b) {
    return $b['similarity'] <=> $a['similarity'];
});

// Limit to top 3 recommendations
$recommended_products = array_slice($recommended_products, 0, 3);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recommended Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card-img-top {
            height: 200px;
            width: 100%;
            object-fit: cover;
        }

        .no-products-message {
            text-align: center;
            margin-top: 50px;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Products Recommendation For You</h1>
    <div class="row">
        <?php if (!empty($recommended_products)): ?>
            <?php foreach ($recommended_products as $item): ?>
                <?php $product = $item['product']; ?>
                <div class="col-md-4 mb-3">
                    <div class="card">
                        <img src="<?php echo 'http://localhost/OAS/index/' . htmlspecialchars($product['image']); ?>" class="card-img-top" alt="Product Image">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                            <p class="card-text"><?php echo htmlspecialchars($product['description']); ?></p>
                            <p class="card-text"><strong>Price:</strong> $<?php echo htmlspecialchars($product['current_price']); ?></p>
                            <p class="card-text"><strong>Similarity Score:</strong> <?php echo htmlspecialchars(number_format($item['similarity'], 4)); ?></p>
                            <a href="place_bids.php?product_id=<?php echo htmlspecialchars($product['product_id']); ?>" class="btn btn-primary">Place Bid</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-products-message">
                <div class="alert alert-warning" role="alert">
                    No recommendations available.
                </div>
                <div class="alert alert-info" role="alert">
                    No current auction products available.
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
// Close the database connection
$conn->close();
?>
