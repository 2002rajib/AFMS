<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

// Log out
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

$role = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Agriculture Farm Management System</title>
    <link rel="stylesheet" href="styles.css">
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
    <div class="main-block">
        <!-- Profile 1 -->
        <div class="profile">
            <img src="rajib.jpg" alt="Person 1">
            <h3>Rajib Goswami</h3>
            <p>Project Manager</p>
            <p>rajiblhs2002@gmail.com</p>
        </div>

        <!-- Profile 2 -->
        <div class="profile">
            <img src="ob.jpg" alt="Person 2">
            <h3>Md. Obaidullah</h3>
            <p>Graphic Designer</p>
            <p>Obaidullah@gmail.com</p>
        </div>
    </div>
                </main>
</body>
</html>
