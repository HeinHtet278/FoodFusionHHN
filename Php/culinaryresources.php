<?php
include '../config/config.php'; 

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Culinary Resources | FoodFusion</title>
  <link rel="stylesheet" href="../CSS/resources.css">
  <script defer src="../JavaScript/resources.js"></script>
</head>
<body>

<?php include("header.php"); ?>

<main class="main-content">
  <h1 class="resource_h1">Culinary Resources</h1>
  <p class= "resource_p">Explore downloadable recipe cards, cooking tutorials, and instructional videos to enhance your culinary skills.</p>

  <!-- Search and Filter Form -->
  <form method="GET" class="filter-form">
    <input type="text" name="search" placeholder="Search by title" 
           value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">

    <select name="type" onchange="this.form.submit()">
      <option value="">All Types</option>
      <option value="recipe_card" <?= (isset($_GET['type']) && $_GET['type']=='recipe_card') ? 'selected' : ''; ?>>Recipe Card</option>
      <option value="tutorial" <?= (isset($_GET['type']) && $_GET['type']=='tutorial') ? 'selected' : ''; ?>>Tutorial</option>
      <option value="video" <?= (isset($_GET['type']) && $_GET['type']=='video') ? 'selected' : ''; ?>>Video</option>
    </select>

    <select name="event" onchange="this.form.submit()">
      <option value="">All Events</option>
      <?php
      $events = $con->query("SELECT event_id, title FROM events ORDER BY title ASC");
      while ($event = $events->fetch_assoc()) {
          $selected = (isset($_GET['event']) && $_GET['event'] == $event['event_id']) ? 'selected' : '';
          echo '<option value="' . $event['event_id'] . '" ' . $selected . '>' . htmlspecialchars($event['title']) . '</option>';
      }
      ?>
    </select>

    <button type="submit">Filter</button>
  </form>

  <div class="resources-container">
    <?php
    // Base query
    $sql = "
      SELECT r.*, e.title AS event_title 
      FROM resource r
      LEFT JOIN events e ON r.event_id = e.event_id
      WHERE r.type IN ('recipe_card','tutorial','video')
    ";

    // Dynamic filter conditions
    $conditions = [];

    if (!empty($_GET['search'])) {
        $search = $con->real_escape_string($_GET['search']);
        $conditions[] = "r.title LIKE '%$search%'";
    }

    if (!empty($_GET['type'])) {
        $type = $con->real_escape_string($_GET['type']);
        $conditions[] = "r.type = '$type'";
    }

    if (!empty($_GET['event'])) {
        $event = intval($_GET['event']);
        $conditions[] = "r.event_id = $event";
    }

    // If there are filters, append them with AND
    if (!empty($conditions)) {
        $sql .= " AND " . implode(" AND ", $conditions);
    }

    $sql .= " ORDER BY r.uploaded_date DESC";

    $result = $con->query($sql);

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo '<div class="resource-card">';
            echo '<h3>' . htmlspecialchars($row['title']) . '</h3>';
            echo '<p><strong>Event:</strong> ' . ($row['event_title'] ? htmlspecialchars($row['event_title']) : 'General') . '</p>';
            echo '<p><strong>Type:</strong> ' . ucfirst($row['type']) . '</p>';
            if (!empty($row['file_url'])) {
                echo '<a href="download.php?resource_id=' . $row['resource_id'] . '" class="download-btn">Download</a>';
            }
            echo '</div>';
        }
    } else {
        echo "<p>No culinary resources found.</p>";
    }
    ?>
  </div>
</main>

<?php include("footer.php"); ?>

</body>
</html>
