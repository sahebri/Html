<?php
include("session.php");
// session_start();

// /* Protect page */
// if (!isset($_SESSION['customer_id'])) {
//     header("Location: login.php");
//     exit();
// }
?>


<!DOCTYPE html>
<html lang="en">  
<head>
    <meta charset="UTF-8">
    <title>Customer Dashboard</title>
    <link rel="stylesheet" href="assests/css/dashboard.css">

</head>

<body>

<!-- ===== HEADER ===== -->
<header class="header">
    <h2>My Dashboard</h2>
    <a href="logout.php" class="logout-btn">Logout</a>
</header>

<!-- ===== DASHBOARD ===== -->
<div class="container">

    <h1>Welcome, <?php echo $_SESSION['name']; ?> 👋</h1>

    <div class="dashboard-box">

        <div class="box">
            <h3>🍽 View Menu</h3>
            <p>Explore our food items</p>
            <a href="menu.php">View Menu</a>
        </div>

        <div class="box">
            <h3>🛒 My Cart</h3>
            <p>Check your cart items</p>
            <a href="cart.php">Go to Cart</a>
        </div>

        <div class="box">
            <h3>📦 My Orders</h3>
            <p>Track your orders</p>
            <a href="my_orders.php">My Orders</a>
        </div>

        <div class="box">
            <h3>👤 My Profile</h3>
            <p>Update your details</p>
            <a href="profile.php">My Profile</a>
        </div>

    </div>

</div>

</body>
</html>







