<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Home</title>
    <link rel="stylesheet" href="assests/css/style.css">
    <link rel="stylesheet" href="assests/css/login.css">
</head>

<body>

<?php include("header.php"); ?>

<div class="login-container">
<h2>Register</h2>
<form action="registercon.php" method="post">
    <input type="text" name="name" placeholder="Enter Name" required>
    <input type="email" name="email" placeholder="Enter Email" required>
    <input type="password" name="password" placeholder="Enter Password" required>
    <button type="Submit">Register</button>
</form>
<p>
    Don't have an account?
    <a href="login.php">Login</a>
</p>
</div>
</body>
</html>

