<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | FoodFusion</title>
    <link rel="stylesheet" href="../CSS/contact.css">
    <script defer src="../JavaScript/contact.js"></script>
</head>
<body>

     <!-- Include Header -->
    <?php include("header.php"); ?>

    <section class="contact-section">
        <div class="contact-container">
            <h1>Contact Us</h1>
            <p>
                Have questions, feedback, or recipe requests?  
                We’d love to hear from you! Fill out the form below, and our team will get back to you shortly.
            </p>

            <form id="contactForm" action="Php/send_message.php" method="POST">
                <div class="form-group">
                    <label for="subject">Subject:</label>
                    <input type="text" id="subject" name="subject" placeholder="Enter your subject" required>
                </div>

                <div class="form-group">
                    <label for="message">Message:</label>
                    <textarea id="message" name="message" rows="5" placeholder="Write your message here..." required></textarea>
                </div>

                <button type="submit" class="btn-submit">Send Message</button>
            </form>

            <div id="response-message"></div>
        </div>
    </section>

    <!-- Include Footer -->
    <?php include("footer.php"); ?>
</body>
</html>
