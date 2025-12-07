<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

$conn = new mysqli('localhost', 'your_username', '', 'agfms');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch user details
$sql = "SELECT * FROM users WHERE user_id='$user_id'";
$result = $conn->query($sql);
$user = $result->fetch_assoc();

// Fetch orders if user is a farmer
$orders = [];
$reviews = [];
if ($role == 'farmer') {
    // Fetch orders for farmer, including phone_number
    $order_sql = "SELECT orders.order_id, orders.buyer_id, orders.product_id, orders.quantity, orders.order_date, orders.delivery_address, orders.phone_number, marketplace.product_name 
                  FROM orders 
                  JOIN marketplace ON orders.product_id = marketplace.product_id 
                  WHERE marketplace.farmer_id = '$user_id'";
    $order_result = $conn->query($order_sql);
    while ($row = $order_result->fetch_assoc()) {
        $orders[] = $row;
    }

    // Fetch reviews for farmer's products
    $review_sql = "SELECT reviews.rating, reviews.comment, reviews.review_date, marketplace.product_name 
                   FROM reviews 
                   JOIN marketplace ON reviews.product_id = marketplace.product_id 
                   WHERE marketplace.farmer_id = '$user_id'";
    $review_result = $conn->query($review_sql);
    while ($row = $review_result->fetch_assoc()) {
        $reviews[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Home - Agriculture Farm Management System</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table th, table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }
        table th {
            background-color: #f4f4f4;
        }
        .section-header {
            margin: 20px 0 10px;
            font-size: 1.2em;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <header>
        <h1>Agriculture Farm Management System</h1>
        <nav>
            <ul>
                <li><a href="home.php"><img src="icons/home.png" alt="Home" class="icon"> Home</a></li>
                <?php if ($role == 'farmer') { ?>
                    <li><a href="manage_farm.php"><img src="icons/manage_farm.png" alt="Manage Farm" class="icon"> Manage Farm</a></li>
                <?php } ?>
                <li><a href="marketplace.php"><img src="icons/marketplace.png" alt="Marketplace" class="icon"> Marketplace</a></li>
                <li><a href="cart.php"><img src="icons/cart.png" alt="My Cart" class="icon"> My Cart</a></li>
                <li><a href="main.php?logout=true"><img src="icons/exit.png" alt="Log Out" class="icon"> Log Out</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <h2>Welcome, <?php echo htmlspecialchars($user['username']); ?>!</h2>
        <div class="user-details">
            <img src="icons/user.png" alt="User" class="user-icon">
            <p>Role: <?php echo ucfirst($user['role']); ?></p>
            <p>Username: <?php echo htmlspecialchars($user['username']); ?></p>
        </div>

        <?php if ($role == 'farmer') { ?>
            <!-- Orders Section -->
            <section>
                <div class="section-header">Your Orders</div>
                <?php if (count($orders) > 0) { ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Buyer ID</th>
                                <th>Product Name</th>
                                <th>Quantity</th>
                                <th>Order Date</th>
                                <th>Delivery Address</th>
                                <th>Contact Info</th> <!-- New column for phone number -->
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order) { ?>
                                <tr>
                                    <td><?php echo $order['order_id']; ?></td>
                                    <td><?php echo $order['buyer_id']; ?></td>
                                    <td><?php echo htmlspecialchars($order['product_name']); ?></td>
                                    <td><?php echo $order['quantity']; ?></td>
                                    <td><?php echo $order['order_date']; ?></td>
                                    <td><?php echo htmlspecialchars($order['delivery_address']); ?></td>
                                    <td><?php echo htmlspecialchars($order['phone_number']); ?></td> <!-- Display phone number -->
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                <?php } else { ?>
                    <p>No orders found.</p>
                <?php } ?>
            </section>

            <!-- Reviews Section -->
            <section>
                <div class="section-header">Product Reviews</div>
                <?php if (count($reviews) > 0) { ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Product Name</th>
                                <th>Rating</th>
                                <th>Comment</th>
                                <th>Review Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reviews as $review) { ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($review['product_name']); ?></td>
                                    <td><?php echo $review['rating']; ?> / 5</td>
                                    <td><?php echo htmlspecialchars($review['comment']); ?></td>
                                    <td><?php echo $review['review_date']; ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                <?php } else { ?>
                    <p>No reviews for your products yet.</p>
                <?php } ?>
            </section>
        <?php } ?>
    </main>
</body>
</html>
