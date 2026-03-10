<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | FoodFusion</title>
    <link rel="stylesheet" href="../CSS/about.css">
    <script defer src="../JavaScript/about.js"></script>
</head>
<body>

    <!-- Include Header -->
    <?php include("header.php"); ?>

    <section class="about">
        <div class="about-content">
            <h1>About Us</h1>
            <p>
                Welcome to <strong>FoodFusion</strong> — where passion meets flavor!  
                At FoodFusion, we believe that cooking is more than just preparing meals — it's a creative journey that brings people together.  
                Our culinary philosophy revolves around <em>innovation, sharing, and sustainability</em>. We strive to make every recipe a fusion of cultures, tastes, and experiences that inspire both home cooks and professionals.
            </p>

            <p>
                Our values are built on three pillars:
            </p>
            <ul >
                <li><strong>Creativity:</strong> Encouraging experimentation and the joy of culinary discovery.</li>
                <li><strong>Community:</strong> Connecting food lovers from all around the world to share their love for cooking.</li>
                <li><strong>Sustainability:</strong> Promoting mindful cooking and responsible sourcing of ingredients.</li>
            </ul>

            <p>
                Behind FoodFusion is a passionate team of chefs, food enthusiasts, and developers dedicated to building a platform that inspires cooking adventures and meaningful connections.
            </p>
        </div>
    </section>

    <section class="team">
        <h2>Meet Our Team</h2>
        <div class="team-container">
            <div class="team-member">
                <img src="../images/chef_rose.jpg" alt="Chef Rose">
                <h3>Chef Rose</h3>
                <p>Head Chef & Culinary Creator</p>
            </div>
            <div class="team-member">
                <img src="../images/chef_jisoo.jpg" alt="Chef Jisoo">
                <h3>Chef Jisoo</h3>
                <p>Recipe Innovator & Food Stylist</p>
            </div>
            <div class="team-member">
                <img src="../images/Lisa.jpg" alt="Lisa">
                <h3>Lisa</h3>
                <p>Web Developer & Project Designer</p>
            </div>
            <div class="team-member">
                <img src="../images/Jennie.jpg" alt="Jennie">
                <h3>Jennie</h3>
                <p>Marketing & Community Manager</p>
            </div>
        </div>
    </section>

    <!-- Include Footer -->
     <?php include ("footer.php");?>

</body>
</html>
