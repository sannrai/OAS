<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: /user/login.php');
    exit();
}

// Include database connection
require 'db_connection.php';

// Fetch products with additional details
$sql = "
    SELECT p.product_id, p.name AS product_name, p.description, p.starting_price, p.current_price, p.image, 
           c.id AS category_id, c.name AS category_name, s.name AS subcategory_name, p.bidding_duration, p.bidding_start_time,
           DATE_ADD(p.bidding_start_time, INTERVAL p.bidding_duration SECOND) AS bidding_end_time,
           p.creation_date, p.place_of_origin, p.artist_name, p.product_condition, p.consent,
           CASE
               WHEN NOW() >= p.bidding_start_time THEN 
                   TIMESTAMPDIFF(SECOND, NOW(), DATE_ADD(p.bidding_start_time, INTERVAL p.bidding_duration SECOND))
               ELSE
                   TIMESTAMPDIFF(SECOND, NOW(), p.bidding_start_time)
           END AS time_remaining
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN subcategories s ON p.subcategory_id = s.id
    WHERE p.status = 'approved'
    ORDER BY p.product_id DESC
";

$result = $conn->query($sql);
$products = [];

if ($result) {
    $products = $result->fetch_all(MYSQLI_ASSOC);
} else {
    echo "Error fetching products: " . $conn->error;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Approved Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .container {
            margin-top: 40px;
        }

        h1 {
            font-size: 2.5rem;
            margin-bottom: 30px;
            text-align: center;
            color: #343a40;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
            overflow: hidden;
            height: 100%;
            background-color: #fff;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }

        .card-img-top {
            height: 250px;
            object-fit: cover;
            transition: opacity 0.3s ease;
        }

        .card-body {
            padding: 20px;
            text-align: center;
        }

        .card-body h5 {
            font-weight: bold;
            font-size: 1.25rem;
            margin-bottom: 15px;
        }

        .card-body p {
            font-size: 0.9rem;
            color: #6c757d;
            line-height: 1.5;
        }

        .card-body .price {
            font-size: 1.15rem;
            color: #212529;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
            padding: 10px 20px;
            font-size: 0.95rem;
            font-weight: 600;
        }

        .btn-primary:hover {
            background-color: #0056b3;
        }

        .countdown {
            font-size: 1rem;
            font-weight: bold;
            margin-top: 10px;
        }

        .countdown.ongoing {
            color: green;
        }

        .countdown.ended {
            color: red;
        }

        .card-text {
            text-align: left;
        }

        .row {
            row-gap: 30px; /* Adds vertical spacing between rows */
        }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container">
    
    <h1>View Approved Products</h1>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        <?php foreach ($products as $product): ?>
            <div class="col">
                <div class="card">
                    <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="Product Image" class="card-img-top">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($product['product_name']); ?></h5>
                        <p class="card-text"><strong>Description:</strong> <?php echo htmlspecialchars($product['description']); ?></p>
                        <p class="card-text"><strong>Category:</strong> <?php echo htmlspecialchars($product['category_name']); ?></p>
                        <p class="card-text"><strong>Subcategory:</strong> <?php echo htmlspecialchars($product['subcategory_name']); ?></p>
                        <p class="price"><strong>Starting Price:</strong> Rs.<?php echo htmlspecialchars($product['starting_price']); ?></p>
                        <p class="price"><strong>Current Price:</strong> Rs.<?php echo htmlspecialchars($product['current_price']); ?></p>
                        <p class="card-text"><strong>Creation Date:</strong> <?php echo htmlspecialchars($product['creation_date']); ?></p>
                        <p class="card-text"><strong>Place of Origin:</strong> <?php echo htmlspecialchars($product['place_of_origin']); ?></p>
                        <p class="card-text"><strong>Artist Name:</strong> <?php echo htmlspecialchars($product['artist_name']); ?></p>
                        <p class="card-text"><strong>Product Condition:</strong> <?php echo htmlspecialchars($product['product_condition']); ?></p>
                        <p class="card-text"><strong>Bidding Duration:</strong> <?php echo htmlspecialchars($product['bidding_duration']); ?> seconds</p>
                        <p class="card-text"><strong>Bidding Start Time:</strong> <?php echo htmlspecialchars($product['bidding_start_time']); ?></p>
                        <p class="countdown" id="countdown-<?php echo $product['product_id']; ?>">
                            <?php 
                                if ($product['time_remaining'] <= 0) {
                                    echo '<span class="ended">Auction Ended</span>';
                                } else {
                                    echo '<span class="ongoing">Auction Ongoing...</span>';
                                }
                            ?>
                        </p>
                        <a href="place_bids.php?product_id=<?php echo $product['product_id']; ?>&category_id=<?php echo $product['category_id']; ?>" class="btn btn-primary">
                            <?php echo $product['time_remaining'] <= 0 ? 'View Auction Details' : 'Place Your Bids'; ?>
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        function initializeCountdown(productId, endTime) {
            var countdownElement = document.getElementById('countdown-' + productId);
            function updateCountdown() {
                var now = new Date();
                var timeRemaining = endTime - now;

                if (timeRemaining <= 0) {
                    countdownElement.textContent = "Auction Ended";
                    countdownElement.classList.remove('ongoing');
                    countdownElement.classList.add('ended');
                    clearInterval(intervalId);
                } else {
                    var seconds = Math.floor((timeRemaining / 1000) % 60);
                    var minutes = Math.floor((timeRemaining / (1000 * 60)) % 60);
                    var hours = Math.floor((timeRemaining / (1000 * 60 * 60)) % 24);
                    var days = Math.floor(timeRemaining / (1000 * 60 * 60 * 24));

                    countdownElement.textContent = days + "d " + hours + "h " + minutes + "m " + seconds + "s ";
                }
            }
            var intervalId = setInterval(updateCountdown, 1000);
            updateCountdown(); // Initial call
        }

        <?php foreach ($products as $product): ?>
            var endTime = new Date();
            <?php if ($product['time_remaining'] <= 0): ?>
                endTime = new Date("<?php echo htmlspecialchars($product['bidding_end_time']); ?>").getTime();
            <?php else: ?>
                endTime = new Date("<?php echo htmlspecialchars($product['bidding_start_time']); ?>").getTime() + <?php echo $product['time_remaining'] * 1000; ?>;
            <?php endif; ?>
            if (!isNaN(endTime)) {
                initializeCountdown(<?php echo $product['product_id']; ?>, endTime);
            }
        <?php endforeach; ?>
    });
</script>

</body>
</html>
