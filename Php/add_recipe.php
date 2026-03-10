<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include '../config/config.php';
include 'log_activity.php';

if (empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name          = trim($_POST['title'] ?? '');
    $short_desc    = trim($_POST['description'] ?? '');
    $ingredients   = trim($_POST['ingredients'] ?? '');
    $cook_time     = intval($_POST['cook_time'] ?? 0);
    $cooking_time  = ($prep_time + $cook_time) . " minutes";
    $cuisine_id    = intval($_POST['cuisine'] ?? 0);
    $dietary_id    = intval($_POST['dietary'] ?? 0);
    $difficulty_id = intval($_POST['difficulty'] ?? 0);
    $user_id       = intval($_SESSION['user_id']);

    // merge description + instructions
    $description = $short_desc . "\n\nInstructions:\n" . $instructions;

    if ($name === '' || $ingredients === '' || $short_desc === '') {
        $_SESSION['message'] = 'Please fill all required fields.';
        header("Location: submission_form.php");
        exit();
    }

    // Handle image upload
    /*$imageName = null;
    if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $targetDir = __DIR__ . '../images/';
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $imageName = time() . '_' . uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], $targetDir . $imageName);
    }*/
        $image=$_FILES['image']['name'];
        $tmp=$_FILES['image']['tmp_name'];
    if($image){
         move_uploaded_file( $tmp,"../images/$image");
    }
    // Insert recipe
    $sql = "INSERT INTO recipe 
            (name, description, ingredient, cooking_time, cuisine_id, dietary_id, difficulty_id, image, user_id)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $con->prepare($sql);
    $stmt->bind_param(
        "sssiiiisi",
        $name,
        $description,
        $ingredients,
        $cooking_time,
        $cuisine_id,
        $dietary_id,
        $difficulty_id,
        $image,
        $user_id
    );

    if ($stmt->execute()) {
        $_SESSION['message'] = 'Recipe submitted successfully!';
        header("Location: recipe.php");
        exit();
    } else {
        $_SESSION['message'] = 'Failed to submit recipe: ' . $stmt->error;
        header("Location: submission_form.php");
        exit();
    }
}

header("Location: submission_form.php");
exit();
