<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include '../config/config.php';
include 'log_activity.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) { echo "<p>Invalid recipe ID.</p>"; exit(); }

$sql = "
 SELECT r.*, c.name AS cuisine_name, d.name AS diet_name, dl.name AS difficulty_name, CONCAT(u.first_name,' ',u.last_name) AS author_name
 FROM recipe r
 LEFT JOIN cuisine c ON r.cuisine_id = c.cuisine_id
 LEFT JOIN dietary_preference d ON r.dietary_id = d.dietary_preference_id
 LEFT JOIN difficulty_level dl ON r.difficulty_id = dl.difficulty_level_id
 LEFT JOIN users u ON r.user_id = u.user_id
 WHERE r.recipe_id = ?
";
$stmt = $con->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
if (!$res || $res->num_rows === 0) { echo "<p>Recipe not found.</p>"; exit(); }
$row = $res->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($recipe['recipe_name']); ?> - FoodFusion</title>
    <link rel="stylesheet" href="../CSS/view_recipe.css">
    <script src="../JavaScript/view_recipe.js"></script>
</head>
<body>
    <main class="view-recipe">
  <h1><?= htmlspecialchars($row['name']); ?></h1>
  <p class="recipe-author">By <?= htmlspecialchars($row['author_name']); ?></p>

  <div class="recipe-image"><img src="../images/<?= htmlspecialchars($row['image'] ?: 'default.png'); ?>" alt=""></div>

  <section class="recipe-info">
    <p><strong>Cuisine:</strong> <?= htmlspecialchars($row['cuisine_name'] ?: 'N/A'); ?></p>
    <p><strong>Difficulty:</strong> <?= htmlspecialchars($row['difficulty_name'] ?: 'N/A'); ?></p>
    <p><strong>Dietary:</strong> <?= htmlspecialchars($row['diet_name'] ?: 'N/A'); ?></p>
    <p><strong>Cooking Time:</strong> <?= htmlspecialchars($row['cooking_time'] ?: 'N/A'); ?></p>
  </section>

  <section><h2>Description</h2><p><?= nl2br(htmlspecialchars($row['description'])); ?></p></section>

  <section><h2>Ingredients</h2><ul>
    <?php foreach (preg_split("/\r\n|\n|\r/", $row['ingredient']) as $ing): if (trim($ing)==='') continue;?>
        <li><?= htmlspecialchars(trim($ing)); ?></li>
    <?php endforeach; ?>
  </ul></section>

  <a href="recipe.php" class="back-btn">← Back to Recipes</a>
</main>
    <?php include 'footer.php'; ?>
</body>
</html>