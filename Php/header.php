<?php
// Always start session for user checks
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>FoodFusion</title>
  <link rel="stylesheet" href="../CSS/header.css" />
</head>
<body>
  <header class="header">
    <!-- ===== Logo ===== -->
    <div class="logo">
      <img src="../images/FoodFusion logo.jpeg" alt="FoodFusion Logo" />
      <h1>FoodFusion</h1>
    </div>

    <a href="#main-content" class="skip-link">Skip to main content</a>

    <!-- ===== Navigation ===== -->
    <nav class="navbar">
      <ul class="home_ul">
        <li><a href="index.php">Home</a></li>
        <li><a href="about.php">About Us</a></li>
        <li><a href="recipe.php">Recipe</a></li>
        <li><a href="community_cookbook.php">Community Cookbook</a></li>
        <li><a href="contact.php">Contact Us</a></li>
        <li><a href="culinaryresources.php">Culinary Resources</a></li>
        <li><a href="educationalresources.php">Educational Resources</a></li>

        <?php if (isset($_SESSION['user_id'])): ?>
          <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
        <li><a href="user_activity_log.php">Admin Activity</a></li>
      <?php endif; ?>
          <li class="user-info">
            <span> Hi, <?= htmlspecialchars($_SESSION['username']); ?></span>
          </li>
          <li>
            <a href="logout.php" class="logout-btn">Logout</a>
          </li>
        <?php else: ?>
          <li>
            <a href="login.php" class="login-link">
              <img src="../images/login_logo.png" alt="Login" class="login-logo" />
            </a>
          </li>
        <?php endif; ?>
      </ul>
    </nav>

    <div class="menu-toggle" id="menu-toggle">☰</div>
  </header>

  <script src="../JavaScript/header.js"></script>
</body>
</html>
