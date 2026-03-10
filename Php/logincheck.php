<?php
session_start();
include("../config/config.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $_SESSION['message'] = "⚠️ Please fill in all fields.";
        header("Location: login.php");
        exit();
    }

    $stmt = $con->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Check if account is locked
        if (!empty($user['locked_until']) && strtotime($user['locked_until']) > time()) {
            $remaining = strtotime($user['locked_until']) - time();
            $minutes = ceil($remaining / 60);
            $_SESSION['message'] = "🚫 Account locked. Try again after $minutes minute(s).";
            header("Location: login.php");
            exit();
        }

        // Verify hashed password
        if (password_verify($password, $user['password'])) {
            // Reset failed attempts
            $reset = $con->prepare("UPDATE users SET failed_attempts = 0, locked_until = NULL WHERE user_id = ?");
            $reset->bind_param("i", $user['user_id']);
            $reset->execute();

            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['first_name'];
            $_SESSION['role'] = $user['role'] ?? 'user';
            $_SESSION['message'] = "✅ Welcome back, " . htmlspecialchars($user['first_name']) . "!";

            header("Location: index.php");
            exit();
        } else {
            // Handle failed attempt
            $failed_attempts = $user['failed_attempts'] + 1;

            if ($failed_attempts >= 3) {
                $lock_time = date("Y-m-d H:i:s", strtotime("+3 minutes"));
                $update = $con->prepare("UPDATE users SET failed_attempts = ?, locked_until = ? WHERE user_id = ?");
                $update->bind_param("isi", $failed_attempts, $lock_time, $user['user_id']);
                $update->execute();
                $_SESSION['message'] = "🚫 Account locked after 3 failed attempts. Try again in 3 minutes.";
            } else {
                $update = $con->prepare("UPDATE users SET failed_attempts = ? WHERE user_id = ?");
                $update->bind_param("ii", $failed_attempts, $user['user_id']);
                $update->execute();
                $_SESSION['message'] = "❌ Incorrect password. Attempt $failed_attempts of 3.";
            }

            header("Location: login.php");
            exit();
        }
    } else {
        $_SESSION['message'] = "❌ No user found with this email.";
        header("Location: login.php");
        exit();
    }
}
?>
