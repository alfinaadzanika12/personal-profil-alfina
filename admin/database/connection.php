<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "personal_profile";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Chek connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// echo "connected successfulyy";
