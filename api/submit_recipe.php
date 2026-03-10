<?php
header("Content-Type: application/json");
include '../config/config.php';
include '../Php/log_activity.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
    exit;
}

$user_id = $_SESSION['user_id'] ?? null;
$name = trim($_POST['name'] ?? '');
$desc = trim($_POST['description'] ?? '');

if (!$user_id || empty($name) || empty($desc)) {
    echo json_encode(["status" => "error", "message" => "Missing required fields"]);
    exit;
}

$stmt = $con->prepare("INSERT INTO recipe (user_id, name, description) VALUES (?, ?, ?)");
$stmt->bind_param("iss", $user_id, $name, $desc);

if ($stmt->execute()) {
    log_activity($con, $user_id, 'api_recipe_add', 'Added recipe via API: ' . $name);
    echo json_encode(["status" => "success", "message" => "Recipe added successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to add recipe"]);
}
?>
