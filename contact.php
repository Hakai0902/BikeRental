<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <link rel="stylesheet" href="contact.css">
</head>
<body>

<header>
    <nav class="navbar">
        <div class="logo">Motorcycle Rentals</div>
        <ul class="nav-links">
            <li><a href="home.php">Home</a></li>
            <li><a href="about.php">About Us</a></li>
            <li><a href="booking.php">Booking Rates</a></li>
            <li><a href="contact.php" class="active">Contact</a></li>
        </ul>
        <a href="userlogout.php" class="logout-btn">LOG OUT</a>
    </nav>
</header>

<section id="contact">
    <h1>Contact Us</h1>
    <div class="contact-container">
        <div class="contact-box">
            <p><strong>📞 Phone:</strong> +977 9800000000</p>
            <p><strong>📧 Email:</strong> info@motorcyclerentals.com</p>
            <p><strong>📍 Location:</strong> Kathmandu, Nepal</p>
        </div>
    </div>
</section>

</body>
</html>
