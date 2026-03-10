<?php
session_start();
include("../config/config.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

    if (empty($subject) || empty($message)) {
        echo "<span style='color: red;'>Please fill in all fields.</span>";
        exit();
    }

    $sql = "INSERT INTO contact (user_id, subject, message) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iss", $user_id, $subject, $message);

    if ($stmt->execute()) {
        echo "<span style='color: green;'> Your message has been sent successfully!</span>";
    } else {
        echo "<span style='color: red;'> Error: Unable to send message. Please try again later.</span>";
    }

    $stmt->close();
    $conn->close();
}
?>
