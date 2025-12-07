<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$conn = new mysqli('localhost', 'your_username', '', 'agfms');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];


if (isset($_POST['confirm_order'])) {
    $delivery_address = $_POST['delivery_address'];
    $phone_number = $_POST['phone_number']; 


    if (!preg_match("/^[0-9]{11}$/", $phone_number)) {
        echo "<p style='color: red;'>Invalid phone number format. Please enter a 11-digit number.</p>";
    } elseif (isset($_POST['product_ids']) && is_array($_POST['product_ids'])) {
        foreach ($_POST['product_ids'] as $product_id) {
            $quantity = $_POST['quantity'][$product_id];
            $sql = "INSERT INTO orders (buyer_id, product_id, quantity, delivery_address, phone_number) 
                    VALUES ('$user_id', '$product_id', '$quantity', '$delivery_address', '$phone_number')";
            if ($conn->query($sql) === TRUE) {

                $delete_sql = "DELETE FROM cart WHERE buyer_id='$user_id' AND product_id='$product_id'";
                $conn->query($delete_sql);
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
        }
        echo "<p style='color: green;'>Order placed successfully!</p>";
    } else {
        echo "<p style='color: red;'>No products in the order.</p>";
    }
}


if (isset($_POST['submit_review'])) {
    $product_id = $_POST['product_id'];
    $rating = $_POST['rating'];
    $comment = $_POST['comment'];
    $sql = "INSERT INTO reviews (user_id, product_id, rating, comment) 
            VALUES ('$user_id', '$product_id', '$rating', '$comment')";
    if ($conn->query($sql) === TRUE) {
        echo "<p>Review submitted successfully!</p>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}


$sql = "SELECT cart.product_id, cart.quantity, marketplace.product_name, 
        marketplace.price, marketplace.product_image 
        FROM cart 
        JOIN marketplace ON cart.product_id = marketplace.product_id 
        WHERE cart.buyer_id='$user_id'";
$result = $conn->query($sql);
$cart_items = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $cart_items[] = $row;
    }
}


$sql = "SELECT orders.product_id, marketplace.product_name 
        FROM orders 
        JOIN marketplace ON orders.product_id = marketplace.product_id 
        WHERE orders.buyer_id='$user_id'";
$order_result = $conn->query($sql);
$ordered_items = [];
if ($order_result->num_rows > 0) {
    while ($row = $order_result->fetch_assoc()) {
        $ordered_items[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Cart - Agriculture Farm Management System</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .tabs { display: flex; justify-content: space-around; }
        .tab-content { display: none; }
        .tab-button.active + .tab-content { display: block; }
        .tab-button { cursor: pointer; background-color:rgb(182, 194, 10); padding: 10px; border: none; outline: none; }
        .tab-button.active { background-color: #ddd; }
        .review-item, .cart-item { border: 1px solid #ccc; margin: 10px; padding: 10px; }
    </style>
</head>
<body>
    <header>
        <h1>Agriculture Farm Management System</h1>
        <nav>
            <ul>
                <li><a href="home.php"><img src="icons/home.png" alt="Home" class="icon"> Home</a></li>
                <li><a href="marketplace.php"><img src="icons/marketplace.png" alt="Marketplace" class="icon"> Marketplace</a></li>
                <li><a href="cart.php"><img src="icons/cart.png" alt="My Cart" class="icon"> My Cart</a></li>
                <li><a href="main.php?logout=true"><img src="icons/exit.png" alt="Log Out" class="icon"> Log Out</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <h2>My Cart</h2>
        <div class="tabs">
            <button class="tab-button" onclick="openTab('cart')">Cart</button>
            <button class="tab-button" onclick="openTab('reviews')">Reviews</button>
        </div>


        <div id="cart" class="tab-content">
            <form method="post" action="">
                <div class="cart-items">
                    <?php if (count($cart_items) > 0) {
                        foreach ($cart_items as $item) {
                            echo "<div class='cart-item'>";
                            echo "<img src='uploads/" . $item['product_image'] . "' alt='" . $item['product_name'] . "' class='product-image'>";
                            echo "<h3>" . $item['product_name'] . "</h3>";
                            echo "<p>Price: ৳" . $item['price'] . "</p>";
                            echo "<p>Quantity: <input type='number' name='quantity[" . $item['product_id'] . "]' value='" . $item['quantity'] . "' min='1'></p>";
                            echo "<input type='hidden' name='product_ids[]' value='" . $item['product_id'] . "'>";
                            echo "</div>";
                        }
                    } else {
                        echo "<p>Your cart is empty.</p>";
                    } ?>
                </div>
                <?php if (count($cart_items) > 0) { ?>
                    <button type="button" onclick="showAddressForm()">Checkout</button>
                <?php } ?>
            </form>
            <form method="post" action="" id="address-form" style="display: none;">
                <h3>Enter Delivery Address</h3>
                <textarea name="delivery_address" required></textarea>
                
                <h3>Enter Phone Number</h3>
                <input type="tel" name="phone_number" pattern="[0-9]{11}" placeholder="Enter 11-digit phone number" required>
                <small>Format: 013456789**</small>
                
                <?php foreach ($cart_items as $item) {
                    echo "<input type='hidden' name='product_ids[]' value='" . $item['product_id'] . "'>";
                    echo "<input type='hidden' name='quantity[" . $item['product_id'] . "]' value='" . $item['quantity'] . "'>";
                } ?>
                <button type="submit" name="confirm_order">Confirm Order</button>
            </form>
        </div>


        <div id="reviews" class="tab-content">
            <h3>Write a Review</h3>
            <form method="post" action="">
                <select name="product_id" required>
                    <option value="">Select Product</option>
                    <?php foreach ($ordered_items as $item) {
                        echo "<option value='" . $item['product_id'] . "'>" . $item['product_name'] . "</option>";
                    } ?>
                </select>
                <label>Rating:</label>
                <select name="rating" required>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">5</option>
                </select>
                <label>Comment:</label>
                <textarea name="comment" required></textarea>
                <button type="submit" name="submit_review">Submit Review</button>
            </form>
        </div>
    </main>
    <script>
        function openTab(tabId) {
            document.querySelectorAll('.tab-content').forEach(tab => tab.style.display = 'none');
            document.querySelectorAll('.tab-button').forEach(btn => btn.classList.remove('active'));
            document.getElementById(tabId).style.display = 'block';
            event.target.classList.add('active');
        }
        document.addEventListener('DOMContentLoaded', () => openTab('cart'));
        function showAddressForm() {
            document.getElementById('address-form').style.display = 'block';
        }
    </script>
</body>
</html>
