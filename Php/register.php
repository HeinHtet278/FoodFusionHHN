<?php
session_start();
include ("../config/config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $phone=$_POST['phone'];

    if (empty($first_name) || empty($last_name) || empty($phone) || empty($email) || empty($password) || empty($confirm_password)) {
        $_SESSION['message'] = "All fields are required!";
        header("Location: register.php");
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['message'] = "Invalid email format!";
        header("Location: register.php");
        exit();
    }

    if ($password !== $confirm_password) {
        $_SESSION['message'] = "Passwords do not match!";
        header("Location: register.php");
        exit();
    }

    // Check existing email
    $stmt = $con->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['message'] = "Email already exists. Please login.";
        header("Location: login.php");
        exit();
    }

    // Encrypt password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert user
    $insert = $con->prepare("INSERT INTO users (first_name, last_name,phone, email, password) VALUES (?, ?, ?, ?, ?)");
    $insert->bind_param("sssss", $first_name, $last_name,$phone, $email, $hashed_password);

    if ($insert->execute()) {
        $_SESSION['message'] = "Registration successful! You can now login.";
        header("Location: login.php");
    } else {
        $_SESSION['message'] = "Registration failed. Please try again.";
        header("Location: register.php");
    }

    $insert->close();
    $stmt->close();
    $con->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FoodFusion - Register</title>
<link rel="stylesheet" href="../CSS/form.css">
<script defer src="../JavaScript/form.js"></script>
</head>
<body>
<div class="form-container">
    <h2>Create Your Account</h2>

    <!-- PHP message placeholder -->
    <?php
    if (isset($_SESSION['message'])) {
        echo "<p class='msg'>" . $_SESSION['message'] . "</p>";
        unset($_SESSION['message']);
    }
    ?>

    <form action="register.php" method="POST" id="registerForm">
        <input type="text" name="first_name" placeholder="First Name" required>
        <input type="text" name="last_name" placeholder="Last Name" required>
        <input type="text" name="phone" placeholder="Phone Number">
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" class="pwd-field" placeholder="Password" id="password" required>
        <input type="password" name="confirm_password" class="pwd-field" placeholder="Confirm Password" id="confirm_password" required>

        <div class="checkbox-row">
        <label class="checkbox-label">
          <input type="checkbox" class="toggle-password"> Show Passwords
        </label>
      </div>

      <div class="checkbox-row">
        <label class="checkbox-label">
          <input type="checkbox" class="robot-check" required> I'm not a robot
        </label>
      </div>

        <button type="submit">Register</button>
        <p>Already have an account? <a href="login.php">Login here</a></p>
    </form>
</div>
</body>
</html>

