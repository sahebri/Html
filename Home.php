<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Home</title>
    <link rel="stylesheet" href="assests/css/style.css">
</head>

<body>

<?php include("header.php"); ?>

<!-- ================= CAROUSEL ================= -->

<div class="carousel">
    <div class="slides">
        <img src="assests/images/food1.jpg" alt="Food 1">
        <img src="assests/images/food2.jpg" alt="Food 2">
        <img src="assests/images/food3.jpg" alt="Food 3">
    </div>

    <button class="prev" onclick="moveSlide(-1)">&#10094;</button>
    <button class="next" onclick="moveSlide(1)">&#10095;</button>

    <div class="dots">
        <span class="dot" onclick="goToSlide(0)"></span>
        <span class="dot" onclick="goToSlide(1)"></span>
        <span class="dot" onclick="goToSlide(2)"></span>
    </div>
</div>

<!-- ================= RESTAURANT INFO ================= -->

<div class="info">
    <h1>Menu Continental Chinese</h1>
    <h2>Location: 63, James Long Road, Behala</h2>

    <h3>
        Lunch: Fri–Sun (11:30 AM) <br>
        Dinner: Mon–Sun (5 PM till late) <br>
        Office Hours: Mon–Sun (9 AM – 5 PM)
    </h3>

    <h4>Contact: 8100432660</h4>
</div>

<!-- ================= ABOUT SECTION ================= -->

<section class="content">
    <h2>About Us</h2>
    <p>
        Welcome to our Continental Chinese Restaurant where taste meets quality.
        We serve freshly prepared dishes using the finest ingredients, combining
        authentic Continental and Chinese flavors. Our mission is to provide
        delicious food in a warm and welcoming environment.
    </p>
</section>

<!-- ================= WHY CHOOSE US ================= -->

<section class="content">
    <h2>Why Choose Us</h2>
    <ul>
        <li>Fresh and high-quality ingredients</li>
        <li>Authentic Continental & Chinese cuisine</li>
        <li>Family-friendly ambience</li>
        <li>Fast service and hygiene guaranteed</li>
        <li>Dine-in and takeaway available</li>
    </ul>
</section>

<!-- ================= FOOTER ================= -->

<?php include("footer.php"); ?>


 
<!-- ================= JS ================= -->


<script src="assests/js/slider.js"></script>

</body>
</html>
