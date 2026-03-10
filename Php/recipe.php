<?php
// recipe.php - Recipe listing with filters
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../config/config.php';
include 'header.php';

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

// Main query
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
    $where_sql
    ORDER BY r.recipe_id DESC
";

$result = $con->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Recipe Collection - FoodFusion</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="../CSS/recipe.css">
  <script src="../JavaScript/recipe.js"></script>
</head>
<body>
<main class="recipe-container">
  <h1 class="page-title">Recipe Collection</h1>
  <p class="page-subtitle">
    A curated collection of diverse recipes from around the world, categorized by cuisine type, dietary preference, and cooking difficulty.
  </p>

  <form class="filter-form" method="get" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;margin:0 auto 20px;max-width:1000px;">
    <form class="filter-form" method="get">
  <select name="cuisine" onchange="this.form.submit()">
    <option value="">All Cuisines</option>
    <?php if ($cuisine_query): while ($row = $cuisine_query->fetch_assoc()): ?>
      <option value="<?= $row['cuisine_id']; ?>" <?= (isset($_GET['cuisine']) && $_GET['cuisine'] == $row['cuisine_id']) ? 'selected' : ''; ?>>
        <?= htmlspecialchars($row['name']); ?>
      </option>
    <?php endwhile; endif; ?>
  </select>

  <select name="diet" onchange="this.form.submit()">
    <option value="">All Dietary Preferences</option>
    <?php if ($diet_query): while ($row = $diet_query->fetch_assoc()): ?>
      <option value="<?= $row['dietary_preference_id']; ?>" <?= (isset($_GET['diet']) && $_GET['diet'] == $row['dietary_preference_id']) ? 'selected' : ''; ?>>
        <?= htmlspecialchars($row['name']); ?>
      </option>
    <?php endwhile; endif; ?>
  </select>

  <select name="difficulty" onchange="this.form.submit()">
    <option value="">All Difficulty Levels</option>
    <?php if ($difficulty_query): while ($row = $difficulty_query->fetch_assoc()): ?>
      <option value="<?= $row['difficulty_level_id']; ?>" <?= (isset($_GET['difficulty']) && $_GET['difficulty'] == $row['difficulty_level_id']) ? 'selected' : ''; ?>>
        <?= htmlspecialchars($row['name']); ?>
      </option>
    <?php endwhile; endif; ?>
  </select>
</form>
  </form>

  <div class="recipe-grid">
    <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <article class="recipe-card">
                <div class="recipe-image">
                    <img src="../images/<?= htmlspecialchars($row['image'] ?: 'default.png'); ?>" alt="<?= htmlspecialchars($row['name']); ?>">
                </div>
                <div class="recipe-content">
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
</main>

<?php include 'footer.php'; ?>
</body>
</html>
