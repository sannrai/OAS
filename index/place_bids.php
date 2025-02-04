<?php
session_start();

// Redirect to login page if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: /user/login.php');
    exit();
}

// Include database connection
require 'db_connection.php';

// Get the product_id from the URL
$product_id = isset($_GET['product_id']) ? (int)$_GET['product_id'] : null;

if (!$product_id) {
    echo "Invalid Product ID.";
    exit();
}

// Fetch the product details from the database
$sql = "
    SELECT p.product_id, p.name AS product_name, p.description, p.starting_price, p.current_price, p.image, 
           c.name AS category_name, s.name AS subcategory_name, p.bidding_duration, p.bidding_start_time, p.user_id AS owner_id
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN subcategories s ON p.subcategory_id = s.id
    WHERE p.product_id = ? AND p.status = 'approved'
";

$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    echo "Product not found or not approved.";
    exit();
}

// Handle bid submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bid_amount = $conn->real_escape_string($_POST['bid_amount']);
    $user_id = $_SESSION['user_id'];

    // Check if the user is the owner of the product
    if ($user_id == $product['owner_id']) {
        echo "You cannot place a bid on your own product.";
    } else {
        // Validate that bid amount is higher than the current price
        if ($bid_amount <= $product['current_price']) {
            echo "Bid must be higher than the current price.";
        } else {
            // Check if the bidding time is still valid
            $bidding_start_time = new DateTime($product['bidding_start_time']);
            $bidding_duration = $product['bidding_duration'] * 1000; // in milliseconds
            $bidding_end_time = $bidding_start_time->getTimestamp() * 1000 + $bidding_duration;
            $current_time = (new DateTime())->getTimestamp() * 1000;

            if ($current_time > $bidding_end_time) {
                echo "Auction has ended.";
            } else {
                // Check if the user has already placed a bid on this product
                $check_bid_sql = "SELECT bid_amount FROM bids WHERE product_id = ? AND user_id = ?";
                $check_bid_stmt = $conn->prepare($check_bid_sql);
                $check_bid_stmt->bind_param('ii', $product_id, $user_id);
                $check_bid_stmt->execute();
                $existing_bid = $check_bid_stmt->get_result()->fetch_assoc();

                if ($existing_bid) {
                    // Update existing bid if new bid amount is higher
                    if ($bid_amount > $existing_bid['bid_amount']) {
                        $update_bid_sql = "UPDATE bids SET bid_amount = ? WHERE product_id = ? AND user_id = ?";
                        $update_bid_stmt = $conn->prepare($update_bid_sql);
                        $update_bid_stmt->bind_param('dii', $bid_amount, $product_id, $user_id);
                        $update_bid_stmt->execute();

                        // Update the current price in the products table
                        $update_price_sql = "UPDATE products SET current_price = ? WHERE product_id = ?";
                        $update_price_stmt = $conn->prepare($update_price_sql);
                        $update_price_stmt->bind_param('di', $bid_amount, $product_id);
                        $update_price_stmt->execute();

                        echo "Bid updated successfully!";
                    } else {
                        echo "Your new bid must be higher than your previous bid.";
                    }
                } else {
                    // Insert new bid
                    $insert_bid_sql = "INSERT INTO bids (product_id, user_id, bid_amount) VALUES (?, ?, ?)";
                    $insert_bid_stmt = $conn->prepare($insert_bid_sql);
                    $insert_bid_stmt->bind_param('iid', $product_id, $user_id, $bid_amount);

                    if ($insert_bid_stmt->execute()) {
                        // Update the current price in the products table
                        $update_price_sql = "UPDATE products SET current_price = ? WHERE product_id = ?";
                        $update_price_stmt = $conn->prepare($update_price_sql);
                        $update_price_stmt->bind_param('di', $bid_amount, $product_id);
                        $update_price_stmt->execute();

                        echo "Bid placed successfully!";
                    } else {
                        echo "Error placing bid: " . $insert_bid_stmt->error;
                    }
                }
            }
        }
    }
}

// Fetch bid history for the product
$bid_history_sql = "
    SELECT b.bid_amount, b.bid_time, u.name AS username, u.user_id AS user_id
    FROM bids b
    LEFT JOIN users u ON b.user_id = u.user_id
    WHERE b.product_id = ?
    ORDER BY b.bid_amount DESC, b.bid_time ASC
";

$bid_history_stmt = $conn->prepare($bid_history_sql);
$bid_history_stmt->bind_param('i', $product_id);
$bid_history_stmt->execute();
$bid_history_result = $bid_history_stmt->get_result();
$bid_history = $bid_history_result->fetch_all(MYSQLI_ASSOC);

// Determine auction status
$bidding_start_time = new DateTime($product['bidding_start_time']);
$bidding_duration = $product['bidding_duration'] * 1000; // in milliseconds
$bidding_end_time = $bidding_start_time->getTimestamp() * 1000 + $bidding_duration;
$current_time = (new DateTime())->getTimestamp() * 1000;
$auction_ended = $current_time > $bidding_end_time;

// Determine the highest bid and the winner
$highest_bid = 0;
$winner_id = null;

foreach ($bid_history as $bid) {
    if ($bid['bid_amount'] > $highest_bid) {
        $highest_bid = $bid['bid_amount'];
        $winner_id = $bid['user_id'];
    }
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Place Your Bid</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card-img-top {
            height: 200px; /* Increased height for the image */
            width: 100%;
            object-fit: cover;
        }
        .product-container {
            display: flex;
            flex-direction: row;
            gap: 20px;
        }
        .product-image {
            flex: 1;
            max-height: 400px; /* Set maximum height for the details column */
            overflow-y: auto; /* Allows scrolling if content exceeds max-height */
        }
        .product-details {
            flex: 2;
            max-height: 400px; /* Set maximum height for the details column */
            overflow-y: auto; 
            /* Allows scrolling if content exceeds max-height */
        }
        .bid-history {
            margin-top: 20px;
        }
    </style>
    <script>function startCountdown(startTime, endTime) {
    const countdownElement = document.getElementById('countdown');
    const bidForm = document.getElementById('bid_form');
    const interval = setInterval(function() {
        const now = new Date().getTime();

        if (now < startTime) {
            // Auction hasn't started yet
            const distanceToStart = startTime - now;
            const hours = Math.floor((distanceToStart % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distanceToStart % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distanceToStart % (1000 * 60)) / 1000);
            countdownElement.innerHTML = "Auction starts in: " + hours + "h " + minutes + "m " + seconds + "s ";
            bidForm.style.display = 'none'; // Hide bid form
        } else if (now >= startTime && now <= endTime) {
            // Auction is ongoing
            const distance = endTime - now;
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);
            countdownElement.innerHTML = hours + "h " + minutes + "m " + seconds + "s ";
            bidForm.style.display = 'block'; // Show bid form
        } else {
            // Auction has ended
            clearInterval(interval);
            countdownElement.innerHTML = "Auction ended";
            bidForm.style.display = 'none'; // Hide bid form
        }
    }, 1000);
}

window.onload = function() {
    const biddingStartTime = new Date('<?php echo $product['bidding_start_time']; ?>').getTime();
    const biddingDuration = <?php echo $product['bidding_duration'] * 1000; ?>;
    const biddingEndTime = biddingStartTime + biddingDuration;
    startCountdown(biddingStartTime, biddingEndTime);
};
function startCountdown(startTime, endTime) {
    const countdownElement = document.getElementById('countdown');
    const bidForm = document.getElementById('bid_form');
    const interval = setInterval(function() {
        const now = new Date().getTime();

        if (now < startTime) {
            // Auction hasn't started yet
            const distanceToStart = startTime - now;
            const hours = Math.floor((distanceToStart % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distanceToStart % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distanceToStart % (1000 * 60)) / 1000);
            countdownElement.innerHTML = "Auction starts in: " + hours + "h " + minutes + "m " + seconds + "s ";
            bidForm.style.display = 'none'; // Hide bid form
        } else if (now >= startTime && now <= endTime) {
            // Auction is ongoing
            const distance = endTime - now;
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);
            countdownElement.innerHTML = hours + "h " + minutes + "m " + seconds + "s ";
            bidForm.style.display = 'block'; // Show bid form
        } else {
            // Auction has ended
            clearInterval(interval);
            countdownElement.innerHTML = "Auction ended";
            bidForm.style.display = 'none'; // Hide bid form
        }
    }, 1000);
}

window.onload = function() {
    const biddingStartTime = new Date('<?php echo $product['bidding_start_time']; ?>').getTime();
    const biddingDuration = <?php echo $product['bidding_duration'] * 1000; ?>;
    const biddingEndTime = biddingStartTime + biddingDuration;
    startCountdown(biddingStartTime, biddingEndTime);
};

    </script>
</head>
<body>
<div class="container mt-5">
    <div class="card">
        <div class="card-header">
            <h2><?php echo htmlspecialchars($product['product_name']); ?></h2>
            <p class="text-muted"><?php echo htmlspecialchars($product['category_name']); ?> > <?php echo htmlspecialchars($product['subcategory_name']); ?></p>
        </div>
        <div class="card-body">
            <div class="product-container">
                <div class="product-image">
                    <img src="<?php echo htmlspecialchars($product['image']); ?>" class="card-img-top" alt="Product Image">
                </div>
                <div class="product-details">
                    <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                    <h5>Starting Price: $<?php echo number_format($product['starting_price'], 2); ?></h5>
                    <h5>Current Price: $<?php echo number_format($product['current_price'], 2); ?></h5>
                    <div id="countdown" class="text-danger"></div>
                </div>
            </div>
            <?php if (!$auction_ended): ?>
                    <!-- Bid Form -->
                    <form id="bid_form" method="POST" class="mt-4">
                        <div class="mb-3">
                            <label for="bid_amount" class="form-label">Your Bid</label>
                            <input type="number" step="0.01" min="<?php echo $product['current_price'] + 0.01; ?>" class="form-control" id="bid_amount" name="bid_amount" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Place Bid</button>
                    </form>
                <?php else: ?>
                    <p class="text-muted">The auction for this product has ended.</p>
                <?php endif; ?>
            </div>

            <!-- Bid History -->
            <div class="bid-history">
                <h5>Bid History</h5>
                <ul class="list-group">
                    <?php foreach ($bid_history as $bid): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <?php echo htmlspecialchars($bid['username']); ?>: $<?php echo number_format($bid['bid_amount'], 2); ?>
                            <?php if ($auction_ended && $bid['user_id'] == $winner_id): ?>
                                <span class="badge bg-success">WINNER</span>
                            <?php elseif (!$auction_ended && $bid['user_id'] == $winner_id): ?>
                                <span class="badge bg-info">LEADING</span>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
    
</div>
<?php
    require 'recommendation_algo.php';
    ?>
</body>
</html>






