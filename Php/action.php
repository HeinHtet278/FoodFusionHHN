<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include '../config/config.php';

if (empty($_SESSION['user_id'])) {
    $_SESSION['message'] = "Please login to post.";
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_post'])) {
    $user_id = intval($_SESSION['user_id']);
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $post_type = trim($_POST['post_type'] ?? '');
    $recipe_id = !empty($_POST['recipe_id']) ? intval($_POST['recipe_id']) : null;
    $imageName = null;

    if ($title === '' || $content === '' || $post_type === '') {
        $_SESSION['message'] = "Please fill required fields.";
        header("Location: add_post.php");
        exit();
    }

    // Handle upload
    if (!empty($_FILES['image']['name'])) {
        $uploadDir = __DIR__ . '/../uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $imageName = time() . '_' . basename($_FILES['image']['name']);
        $target = $uploadDir . $imageName;
        if (!move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            $imageName = null;
        }
    }

    $stmt = $con->prepare("INSERT INTO community_cookbook (user_id, recipe_id, title, content, image, post_type, contribution_date) VALUES (?, ?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("iissss", $user_id, $recipe_id, $title, $content, $imageName, $post_type);
    // Note: mysql/mysqli bind_param requires types matching number of fields. Because post_type is last string, adjust types:
    // We'll rebuild prepared call correctly:
    $stmt->close();

    // correct prepared statement:
    $stmt = $con->prepare("INSERT INTO community_cookbook (user_id, recipe_id, title, content, image, post_type, contribution_date) VALUES (?, ?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("iissss", $user_id, $recipe_id, $title, $content, $imageName, $post_type);

    if ($stmt->execute()) {
        $_SESSION['message'] = "Your post has been published!";
        header("Location: community_cookbook.php");
        exit();
    } else {
        $_SESSION['message'] = "Failed to publish your post. " . $stmt->error;
        header("Location: add_post.php");
        exit();
    }
}
header("Location: community_cookbook.php");
exit();
