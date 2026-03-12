<?php
$host = "localhost";
$user = "epiz_12345678";
$password = "";
$database = "workshop";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

session_start();
?>
