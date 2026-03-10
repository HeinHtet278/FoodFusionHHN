<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>FoodFusion - Login</title>
<link rel="stylesheet" href="../CSS/form.css">
<script defer src="../JavaScript/form.js"></script>
</head>
<body>
<div class="form-container">
    <h2>Login</h2>

    <?php
    if (isset($_SESSION['message'])) {
        echo "<p class='msg'>" . $_SESSION['message'] . "</p>";
        unset($_SESSION['message']);
    }
    ?>

    <form action="logincheck.php" method="POST">
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" class="pwd-field" placeholder="Password" required>

        <div class="checkbox-row">
        <label class="checkbox-label">
          <input type="checkbox" class="toggle-password"> Show Password
        </label>
      </div>

      <div class="checkbox-row">
        <label class="checkbox-label">
          <input type="checkbox" class="robot-check" required> I'm not a robot
        </label>
      </div>

        <button type="submit">Login</button>
        <p>Don’t have an account? <a href="register.php">Register here</a></p>
    </form>
</div>
</body>
</html>
