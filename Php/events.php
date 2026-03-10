<?php
session_start();

// Include database connection
include '../config/config.php';

// Check connection
if (!isset($con)) {
    die("Database connection (\$con) not defined!");
}
if ($con->connect_error) {
    die("Database connection failed: " . $con->connect_error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Events | FoodFusion</title>
    <link rel="stylesheet" href="../CSS/events.css">
    <script defer src="../JavaScript/events.js"></script>
</head>
<body>

    <?php include("header.php"); ?>

    <main class="container">

        <!-- Page Introduction -->
        <section class="intro">
            <h1>Upcoming Events</h1>
            <p>Stay up to date with FoodFusion's latest culinary events, workshops, and cooking classes. Find dates, locations, and brief descriptions of all upcoming events.</p>
        </section>

        <!-- Events List -->
        <section class="events-section">
            <div class="events-list">

                <?php
                // Fetch upcoming events
                $sql = "SELECT e.event_id, e.title, e.description, e.event_date, e.location, 
                               IFNULL(u.first_name, '') AS first_name, IFNULL(u.last_name, '') AS last_name
                        FROM events e
                        LEFT JOIN users u ON e.user_id = u.user_id
                        WHERE e.event_date >= CURDATE()
                        ORDER BY e.event_date ASC";

                if ($stmt = $con->prepare($sql)) {
                    $stmt->execute();
                    $res = $stmt->get_result();

                    if ($res->num_rows === 0) {
                        echo "<p>No upcoming events at the moment. Please check back later.</p>";
                    } else {
                        while ($row = $res->fetch_assoc()) {
                            $eid = (int)$row['event_id'];
                            $etitle = htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8');
                            $edate = date("M j, Y", strtotime($row['event_date']));
                            $eloc = htmlspecialchars($row['location'], ENT_QUOTES, 'UTF-8');
                            $edesc = htmlspecialchars(substr($row['description'], 0, 200), ENT_QUOTES, 'UTF-8');
                            $organizer = trim(htmlspecialchars($row['first_name'] . ' ' . $row['last_name']));

                            echo "<div class='event-item'>";
                            echo "<h2>{$etitle}</h2>";
                            echo "<p class='event-meta'>Date: {$edate} • Location: {$eloc}</p>";
                            if (!empty($organizer)) {
                                echo "<p class='event-organizer'>Organized by: {$organizer}</p>";
                            }
                            echo "<p class='event-desc'>{$edesc}</p>";
                            echo "</div>";
                        }
                    }

                    $stmt->close();
                } else {
                    echo "<p>Error loading events: " . htmlspecialchars($con->error) . "</p>";
                }
                ?>

            </div>
        </section>

    </main>

    <?php include("footer.php"); ?>

</body>
</html>
