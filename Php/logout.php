<?php
session_start();
session_unset();
session_destroy();
header("Location: index.php"); // adjust path if needed
exit();
?>
