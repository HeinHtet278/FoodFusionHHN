<?php
include '../config/config.php';
session_start();

$result = $con->query("
  SELECT a.activity_time, a.action_type, a.description, u.first_name, u.last_name
  FROM user_activity a
  LEFT JOIN users u ON a.user_id = u.user_id
  ORDER BY a.activity_time DESC
  LIMIT 50
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Activity Log | FoodFusion Admin</title>
  <link rel="stylesheet" href="../CSS/admin.css">
  <script defer src="../JavaScript/admin.js"></script>
</head>
<body>
  <h1>User Activity Log</h1>

  <div class="activity-container">
    <div class="search-bar">
      <input type="text" id="searchInput" placeholder="Search activity...">
    </div>

    <table>
      <thead>
        <tr>
          <th>User</th>
          <th>Action</th>
          <th>Description</th>
          <th>Time</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
          <tr>
            <td data-label="User"><?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?></td>
            <td data-label="Action"><?= htmlspecialchars($row['action_type']) ?></td>
            <td data-label="Description"><?= htmlspecialchars($row['description']) ?></td>
            <td data-label="Time"><?= htmlspecialchars($row['activity_time']) ?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
