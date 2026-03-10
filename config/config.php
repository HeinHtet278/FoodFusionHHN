<?php

$host = "localhost";
$user = "root";
$pass = "";              
$dbname = "foodfusionhhn"; 

$con = new mysqli($host, $user, $pass, $dbname);

if ($con->connect_error) {
    die("Database connection failed: " . $con->connect_error);
}

// set charset
$con->set_charset("utf8mb4");
?>
