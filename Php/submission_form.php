<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include '../config/config.php';

if (empty($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$cuisine_q = $con->query("SELECT cuisine_id, name FROM cuisine ORDER BY name ASC");
$diet_q = $con->query("SELECT dietary_preference_id, name FROM dietary_preference ORDER BY name ASC");
$diff_q = $con->query("SELECT difficulty_level_id, name FROM difficulty_level ORDER BY name ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Share Your Recipe</title>
  <link rel="stylesheet" href="../CSS/submission_form.css">
  <script defer src="../JavaScript/submission_form.js"></script>
</head>
<body>
  <main class="submission-container">
    <div class="form-card">
      <div class="title">
        <h2 class="form_title">Share Your Recipe</h2>
      </div>

      <?php if (!empty($_SESSION['message'])): ?>
        <p class="message"><?= htmlspecialchars($_SESSION['message']); unset($_SESSION['message']); ?></p>
      <?php endif; ?>

      <form action="add_recipe.php" method="POST" enctype="multipart/form-data" class="submission-form">
        <!-- First Row: Image and short data -->
        <div class="form-row">
          <div class="image-section">
            <div id="image-preview-space">
              <img src="../images/default.png" alt="Default Preview" id="preview-image">
            </div>
            <button type="button" class="upload-btn" onclick="document.getElementById('image').click();">
              Upload Image
            </button>
            <input type="file" id="image" name="image" accept="image/*" style="display:none;" onchange="previewImage(event)">
          </div>

          <div class="short-data-fields">
            <div class="form-group">
              <div>
                <label for="title">Recipe Title</label>
                <input type="text" class="data-input" id="recipe_title" name="title" placeholder="Recipe title" required>
              </div>

              <div>
                <label for="difficulty">Cooking Difficulty</label>
                <select id="difficulty" name="difficulty" class="cook-diff" required>
                  <option value="">-- Select --</option>
                  <?php while ($row = $diff_q->fetch_assoc()): ?>
                    <option value="<?= $row['difficulty_level_id']; ?>"><?= htmlspecialchars($row['name']); ?></option>
                  <?php endwhile; ?>
                </select>
              </div>
            </div><br>

            <div class="description-group">
              <label for="description">Recipe Description</label>
              <textarea class="cook-diff" id="recipe_description" name="description" placeholder="Short description of your recipe" rows="2" required></textarea>
            </div>
            <br>

            <div class="form-group">
              <div>
                <label for="cuisine">Cuisine Type</label>
                <select class="data-input" id="cuisine" name="cuisine" required>
                  <option value="">-- Select --</option>
                  <?php while ($row = $cuisine_q->fetch_assoc()): ?>
                    <option value="<?= $row['cuisine_id']; ?>"><?= htmlspecialchars($row['name']); ?></option>
                  <?php endwhile; ?>
                </select>
              </div>

              <div>
                <label for="dietary">Dietary Preference</label>
                <select class="data-input" id="dietary" name="dietary" required>
                  <option value="">-- Select --</option>
                  <?php while ($row = $diet_q->fetch_assoc()): ?>
                    <option value="<?= $row['dietary_preference_id']; ?>"><?= htmlspecialchars($row['name']); ?></option>
                  <?php endwhile; ?>
                </select>
              </div>
            </div><br>

            <div class="form-group">
              <div>
                <label for="cook_time">Cook Time (minutes)</label>
                <input type="number" class="cook-diff" id="cook_time" name="cook_time" placeholder="Cooking time" required>
              </div>
            </div>
          </div>
        </div>

        <!-- Second Row -->
        <div class="form-row">
          <div class="ingredient" style="flex:1;">
            <label for="ingredients">Ingredients</label>
            <textarea id="ingredients" class="cook-diff" name="ingredients" placeholder="List ingredients here" rows="6" required></textarea>
          </div>
        </div>

        <button type="submit" class="submit-btn">Submit Recipe</button>
      </form>
    </div>
  </main>
</body>
</html>
