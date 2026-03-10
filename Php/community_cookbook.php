<?php
// ===== Start session safely =====
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../config/config.php'; // Database connection
include 'log_activity.php';

// ===== Handle filtering =====
$filter = $_GET['filter'] ?? '';

// ===== Build Query =====
if ($filter) {
    $stmt = $con->prepare("
        SELECT 
            cc.community_cookbook_id AS id,
            cc.title,
            cc.content,
            cc.image,
            cc.post_type,
            cc.contribution_date,
            r.recipe_id,
            r.name AS recipe_name,
            u.first_name,
            u.last_name
        FROM community_cookbook cc
        LEFT JOIN recipe r ON cc.recipe_id = r.recipe_id
        INNER JOIN users u ON cc.user_id = u.user_id
        WHERE cc.post_type = ?
        ORDER BY cc.contribution_date DESC
    ");
    $stmt->bind_param("s", $filter);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $query = "
        SELECT 
            cc.community_cookbook_id AS id,
            cc.title,
            cc.content,
            cc.image,
            cc.post_type,
            cc.contribution_date,
            r.recipe_id,
            r.name AS recipe_name,
            u.first_name,
            u.last_name
        FROM community_cookbook cc
        LEFT JOIN recipe r ON cc.recipe_id = r.recipe_id
        INNER JOIN users u ON cc.user_id = u.user_id
        ORDER BY cc.contribution_date DESC
    ";
    $result = $con->query($query);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Community Cookbook - FoodFusion</title>
  <link rel="stylesheet" href="../CSS/commmunity_cookbook.css">
</head>
<body>
<?php include 'header.php'; ?>

<main class="cookbook-container">
  <!-- ===== Intro Section ===== -->
  <h1 class="page-title">Community Cookbook</h1>
  <p class="page-subtitle">
    A collaborative space where members can share their favourite <strong>recipes</strong>,
    helpful <strong>cooking tips</strong>, and memorable <strong>culinary experiences</strong>
    with the FoodFusion community. Join us to inspire others, exchange kitchen ideas,
    and celebrate the joy of cooking together!
  </p>

  <!-- ===== Share Button ===== -->
  <div class="community-actions">
  <div class="buttons">
    <a href="submission_form.php" class="btn primary">+ Share Your Recipe</a><br>
    <a href="add_post.php" class="btn secondary">+ Share Tip or Experience</a>
  </div>
</div>


  <!-- ===== Filter Dropdown ===== -->
  <form method="GET" class="community-filter-form">
    <label for="filter">Filter Posts:</label>
    <select name="filter" id="filter" onchange="this.form.submit()">
      <option value="">All Posts</option>
      <option value="recipe" <?= ($filter === 'recipe') ? 'selected' : ''; ?>>Recipes</option>
      <option value="tip" <?= ($filter === 'tip') ? 'selected' : ''; ?>>Cooking Tips</option>
      <option value="experience" <?= ($filter === 'experience') ? 'selected' : ''; ?>>Culinary Experiences</option>
    </select>
  </form>

  <!-- ===== Cookbook Grid ===== -->
  <div class="cookbook-grid">
    <?php if ($result && $result->num_rows > 0): ?>
      <?php while ($post = $result->fetch_assoc()): ?>
        <div class="cookbook-card fade-in">
          <!-- Image -->
          <div class="cookbook-image">
            <img src="../uploads/<?= htmlspecialchars($post['image'] ?? 'default.png'); ?>" 
                 alt="<?= htmlspecialchars($post['title'] ?? 'Post Image'); ?>">
          </div>

          <!-- Content -->
          <div class="cookbook-content">
            <h3><?= htmlspecialchars($post['title']); ?></h3>

            <p class="cookbook-meta">
              🧾 <strong><?= ucfirst($post['post_type']); ?></strong> · 
              👩‍🍳 <?= htmlspecialchars(($post['first_name'] ?? '') . ' ' . ($post['last_name'] ?? '')); ?>
              <?php if (!empty($post['recipe_name'])): ?>
                · Linked Recipe: <strong><?= htmlspecialchars($post['recipe_name']); ?></strong>
              <?php endif; ?>
            </p>

            <p class="cookbook-desc">
              <?= nl2br(htmlspecialchars(substr($post['content'], 0, 150))); ?>...
            </p>

            <p class="cookbook-date">
              📅 <?= date("F j, Y", strtotime($post['contribution_date'])); ?>
            </p>

            <?php if ($post['post_type'] === 'recipe' && !empty($post['recipe_id'])): ?>
              <a href="view_recipe.php?id=<?= $post['recipe_id']; ?>" class="view-btn">View Recipe</a>
            <?php elseif ($post['post_type'] === 'tip'): ?>
              <a href="#" class="view-btn">View Cooking Tip</a>
            <?php elseif ($post['post_type'] === 'experience'): ?>
              <a href="#" class="view-btn">Read Experience</a>
            <?php endif; ?>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p class="no-posts">No community posts yet. Be the first to share something!</p>
    <?php endif; ?>
  </div>
</main>

<?php include 'footer.php'; ?>
</body>
</html>
