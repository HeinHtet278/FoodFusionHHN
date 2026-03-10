<?php 
include '../config/config.php';

?>
<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $firstname = trim($_POST['firstname']);
    $lastname = trim($_POST['lastname']);
    $phone = trim($_POST['phonenumber']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirmpassword'];

    // Basic validation
    if (empty($firstname) || empty($lastname) || empty($email) || empty($password)) {
        $_SESSION['message'] = "Please fill in all fields.";
        header("Location: index.php");
        exit();
    }

    if ($password !== $confirm) {
        $_SESSION['message'] = "Passwords do not match!";
        header("Location: index.php");
        exit();
    }

    // Check existing email
    $check = $con->prepare("SELECT * FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['message'] = "Email already registered!";
        header("Location: index.php");
        exit();
    }

    // Hash password
    $hashed = password_hash($password, PASSWORD_DEFAULT);

    // Insert user
    $stmt = $con->prepare("
        INSERT INTO users (first_name, last_name, phone, email, password, failed_attempts, locked_until)
        VALUES (?, ?, ?, ?, ?, 0, NULL)
    ");
    $stmt->bind_param("sssss", $firstname, $lastname, $phone, $email, $hashed);

    if ($stmt->execute()) {
        $_SESSION['message'] = "Registration successful! Please log in.";
        header("Location: login.php");
        exit();
    } else {
        $_SESSION['message'] = "Error: " . $stmt->error;
        header("Location: index.php");
        exit();
    }
}
?>
<?php
// Fetch dropdown data
$cuisine_query = $con->query("SELECT cuisine_id, name FROM cuisine ORDER BY name ASC");
$diet_query = $con->query("SELECT dietary_preference_id, name FROM dietary_preference ORDER BY name ASC");
$difficulty_query = $con->query("SELECT difficulty_level_id, name FROM difficulty_level ORDER BY name ASC");

// Build WHERE clause safely using ints from GET
$where = [];
if (!empty($_GET['cuisine'])) {
    $where[] = "r.cuisine_id = " . intval($_GET['cuisine']);
}
if (!empty($_GET['diet'])) {
    $where[] = "r.dietary_id = " . intval($_GET['diet']);
}
if (!empty($_GET['difficulty'])) {
    $where[] = "r.difficulty_id = " . intval($_GET['difficulty']);
}
$where_sql = $where ? "WHERE " . implode(" AND ", $where) : "";
$query = "
    SELECT 
        r.recipe_id, r.name, r.description, r.image, r.cooking_time,
        c.name AS cuisine_name,
        d.name AS diet_name,
        dl.name AS difficulty_name,
        CONCAT(u.first_name, ' ', u.last_name) AS author_name
    FROM recipe r
    LEFT JOIN cuisine c ON r.cuisine_id = c.cuisine_id
    LEFT JOIN dietary_preference d ON r.dietary_id = d.dietary_preference_id
    LEFT JOIN difficulty_level dl ON r.difficulty_id = dl.difficulty_level_id
    LEFT JOIN users u ON r.user_id = u.user_id
    ORDER BY r.recipe_id DESC
    Limit 3
";

$result = $con->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>FoodFusion | Home</title>
  <link rel="stylesheet" href="../CSS/index.css" />
  <script src="../JavaScript/index.js"></script>
</head>
<body>
<?php include 'header.php'; ?>
  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-content">
      <h1>Welcome to <span>FoodFusion</span></h1>
      <p>Bringing people together through the art of cooking. Discover, create, and share your love for food.</p>
        <button id="joinBtn">Join Us</button>
    
    </div>
  </section>
  </div>


<!-- Popup Modal -->
<div id="joinModal" class="modal">
  <div class="modal-content">
    <span class="close">&times;</span>
    <h2>Create Your Account</h2>
    <form id="registerForm" method="POST" action="index.php">
      <input type="text" name="firstname" placeholder="First Name" required>
      <input type="text" name="lastname" placeholder="Last Name" required>
      <input type="text" name="phonenumber" placeholder="Phone Number" required>
      <input type="email" name="email" placeholder="Email Address" required>
      <input type="password" name="password" id="password" placeholder="Password" required>
      <input type="password" name="confirmpassword" id="confirmPassword" placeholder="Confirm Password" required>

      <label><input type="checkbox" id="showPasswords"> Show Passwords</label>
      <label><input type="checkbox" required> I'm not a robot</label>

      <button type="submit" class="submit-btn">Register</button>
      <p>Already have an account? <a href="login.php">Login here</a></p>
    </form>
  </div>
</div>

<section class="featured_recipe">
    <h2>Featured Recipes </h2>
    <div class="featured_recipe_grid">
    <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <article class="featured_recipe_card">
                <div class="featured_recipe_image">
                    <img src="../images/<?= htmlspecialchars($row['image'] ?: 'default.png'); ?>" alt="<?= htmlspecialchars($row['name']); ?>">
                </div>
                <div class="featured_recipe_content">
                    <h3><?= htmlspecialchars($row['name']); ?></h3>
                    <p class="recipe-author">By: <?= htmlspecialchars($row['author_name']); ?></p>
                    <p class="recipe-desc"><?= substr(htmlspecialchars($row['description']), 0, 120) . '...'; ?></p>
                    <p class="recipe-meta"><?= htmlspecialchars($row['cuisine_name'] ?: 'N/A'); ?> | <?= htmlspecialchars($row['diet_name'] ?: 'N/A'); ?> | <?= htmlspecialchars($row['difficulty_name'] ?: 'N/A'); ?></p>
                    <a href="view_recipe.php?id=<?= intval($row['recipe_id']); ?>" class="view-btn">View Recipe</a>
                </div>
            </article>
        <?php endwhile; ?>
    <?php else: ?>
        <p style="text-align:center;color:#888;">No recipes found.</p>
    <?php endif; ?>
  </div>
</section>
    
  <!-- News Feed Section -->
  <section class="news-feed">
    <h2> Culinary Trends</h2>
    <div class="news-items">
      <article class="news-card">
        <img src="../images/VeganDelights.jpeg" alt="Vegan Delights">
        <h3>Vegan Delights on the Rise</h3>
        <p>Explore plant-based recipes that redefine taste and health.</p>
      </article>

      <article class="news-card">
        <img src="../images/SweetInnovations.jpg" alt="Sweet Innovations">
        <h3>Sweet Innovations</h3>
        <p>Discover how pastry chefs are blending art and flavor.</p>
      </article>

      <article class="news-card">
        <img src="../images/HealthyComfortFood.jpg" alt="Healthy Comfort Food">
        <h3>Healthy Comfort Food</h3>
        <p>Enjoy the best of both worlds — taste and nutrition combined.</p>
      </article>
    </div>
  </section>
  
  <!-- Carousel Section -->
  <section class="carousel">
    <h2>Upcoming Cooking Events</h2>
    <div class="carousel-container">

      <div class="carousel-slide fade">
        <img src="../images/MasteringItalianCuisine.jpg" alt="Mastering Italian Cuisine Event">
        <div class="caption">Mastering Italian Cuisine - Oct 25</div>
      </div>

      <div class="carousel-slide fade">
        <img src="../images/Bake&Bond.jpg" alt="Bake and Bond Event">
        <div class="caption">Bake & Bond - Nov 10</div>
      </div>

      <div class="carousel-slide fade">
        <img src="../images/Christmas.jpg" alt="Festive Feast Workshop">
        <div class="caption">Festive Feast Workshop - Dec 25</div>
      </div>

      <div class="carousel-slide fade">
        <img src="../images/AsianStreetFood.jpg" alt="Asian Street Food Masterclass">
        <div class="caption">Asian Street Food Masterclass - Jan 12</div>
      </div>

      <div class="carousel-slide fade">
        <img src="../images/meal-prep-dishes.jpg" alt="Healthy Meal Prep Bootcamp">
        <div class="caption">Healthy Meal Prep Bootcamp - Feb 5</div>
      </div>

      <div class="carousel-slide fade">
        <img src="../images/ChocolateArt.jpg" alt="Chocolate Art & Dessert Creation">
        <div class="caption">Chocolate Art & Dessert Creation - Mar 14</div>
      </div>

      <div class="carousel-slide fade">
        <img src="../images/Global_Fusion_Cuisine_Night.webp" alt="Global Fusion Cuisine Night">
        <div class="caption">Global Fusion Cuisine Night - Apr 9</div>
      </div>

      <!-- Navigation Buttons -->
      <a class="prev" onclick="changeSlide(-1)">&#10094;</a>
      <a class="next" onclick="changeSlide(1)">&#10095;</a>
    </div>

    <!-- Dots -->
    <div class="dots">
      <span class="dot" onclick="currentSlide(1)"></span>
      <span class="dot" onclick="currentSlide(2)"></span>
      <span class="dot" onclick="currentSlide(3)"></span>
      <span class="dot" onclick="currentSlide(4)"></span>
      <span class="dot" onclick="currentSlide(5)"></span>
      <span class="dot" onclick="currentSlide(6)"></span>
      <span class="dot" onclick="currentSlide(7)"></span>
    </div>
  </section>


  <!-- Footer -->
  <footer class="footer">
    <?php include 'footer.php'; ?>
  </footer>
  
<!-- Cookie Consent -->
  <div id="cookieConsent" class="cookie-consent">
  <p>This website uses cookies to ensure you get the best experience. <a href="privacy_policy.php">Learn more</a>.</p>
  <button id="acceptCookies">Accept</button>
</div>

</body>
</html>
