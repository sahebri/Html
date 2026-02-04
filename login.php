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
<h2>Login</h2>
<form action="logincon.php" method="post">
    <input type="email" name="email" placeholder="Enter Email" required>
    <input type="password" name="password" placeholder="Enter Password" required>
    <button type="Submit">Login</button>
</form>
<p>
    Don't have an account?
    <a href="register.php">Register</a>
</p>
</div>
</body>
</html>

