<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include '../config/config.php';

// Filters
$search = isset($_GET['search']) ? $con->real_escape_string($_GET['search']) : '';
$type = isset($_GET['type']) ? $con->real_escape_string($_GET['type']) : '';
$event = isset($_GET['event']) ? intval($_GET['event']) : 0;

// Query base — only downloadable resources (video or infographic)
$sql = "
    SELECT r.*, e.title AS event_title 
    FROM resource r
    LEFT JOIN events e ON r.event_id = e.event_id
    WHERE r.file_url IS NOT NULL 
      AND r.file_url != ''
      AND r.type IN ('video', 'infographic')
";

// Apply filters
if ($search) $sql .= " AND r.title LIKE '%$search%'";
if ($type) $sql .= " AND r.type = '$type'";
if ($event) $sql .= " AND r.event_id = $event";

$sql .= " ORDER BY r.uploaded_date DESC";
$result = $con->query($sql);

// Fetch dropdowns
$type_q = $con->query("SELECT DISTINCT type FROM resource WHERE type IN ('video', 'infographic')");
$event_q = $con->query("SELECT event_id, title FROM events ORDER BY title ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Educational Resources</title>
  <link rel="stylesheet" href="../CSS/resources.css">
  <script defer src="../JavaScript/resources.js"></script>
</head>
<body>
<?php include("header.php"); ?>

<main class="main-content">
  <h1 class="resource_h1">Educational Resources</h1>
  <p class= "resource_p">Access downloadable infographics and videos on renewable energy topics to boost your knowledge.</p>

  <!-- Filter Form -->
  <form method="GET" class="filter-form">
      <input 
          type="text" 
          name="search" 
          placeholder="Search by title" 
          value="<?= htmlspecialchars($search) ?>"
      >

      <select name="type">
          <option value="">All Types</option>
          <option value="infographic" <?= $type == 'infographic' ? 'selected' : '' ?>>Infographic</option>
          <option value="video" <?= $type == 'video' ? 'selected' : '' ?>>Video</option>
      </select>

      <select name="event">
          <option value="">All Events</option>
          <?php while ($e = $event_q->fetch_assoc()): ?>
              <option value="<?= $e['event_id'] ?>" <?= $event == $e['event_id'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($e['title']) ?>
              </option>
          <?php endwhile; ?>
      </select>

      <button type="submit">Filter</button>
  </form>

  <!-- Resources Display -->
  <div class="resources-container">
      <?php if ($result->num_rows > 0): ?>
          <?php while ($row = $result->fetch_assoc()): ?>
              <div class="resource-card">
                  <h3><?= htmlspecialchars($row['title']) ?></h3>
                  <p class= "resource_p"><strong>Event:</strong> <?= htmlspecialchars($row['event_title'] ?? 'General') ?></p>
                  <p class= "resource_p"><strong>Type:</strong> <?= ucfirst($row['type']) ?></p>
                  <a href="<?= htmlspecialchars($row['file_url']) ?>" class="download-btn" download>Download</a>
              </div>
          <?php endwhile; ?>
      <?php else: ?>
          <p>No educational resources found.</p>
      <?php endif; ?>
  </div>
</main>

<?php include ("footer.php"); ?>
</body>
</html>
