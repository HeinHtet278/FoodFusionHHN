<?php
// log_activity.php
function log_activity($con, $user_id, $action, $details = '') {
    $stmt = $con->prepare("INSERT INTO user_activity (user_id, action_type, description) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $user_id, $action, $details);
    $stmt->execute();
}
?>
