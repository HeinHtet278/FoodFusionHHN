<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include '../config/config.php';

if (empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// fetch recipes for linking
$recipes = $con->query("SELECT recipe_id, name FROM recipe ORDER BY name ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Post</title>
    <link rel="stylesheet" href="../CSS/add_post.css">
</head>
<body>
<?php include 'header.php'; ?>

<main class="add-post">
  <h1>Share a New Post</h1>
  <?php if (!empty($_SESSION['message'])): ?><p class="message"><?= htmlspecialchars($_SESSION['message']); unset($_SESSION['message']); ?></p><?php endif; ?>

  <form action="action.php" method="POST" enctype="multipart/form-data">
    <label for="post_type">Type</label>
    <select name="post_type" id="post_type" required>
      <option value="">-- Select --</option>
      <option value="recipe">Recipe</option>
      <option value="tip">Cooking Tip</option>
      <option value="experience">Culinary Experience</option>
    </select>

    <label for="title">Title</label>
    <input type="text" name="title" id="title" required>

    <label for="content">Content</label>
    <textarea name="content" id="content" rows="6" required></textarea>

    <label for="recipe_id">Link a Recipe (optional)</label>
    <select name="recipe_id" id="recipe_id">
      <option value="">-- None --</option>
      <?php while ($r = $recipes->fetch_assoc()): ?>
        <option value="<?= $r['recipe_id']; ?>"><?= htmlspecialchars($r['name']); ?></option>
      <?php endwhile; ?>
    </select>

    <label for="image">Upload Image (optional)</label>
    <input type="file" name="image" id="image" accept="image/*">

    <button type="submit" name="add_post">Publish Post</button>
  </form>
</main>

<?php include 'footer.php'; ?>
</body>
</html>