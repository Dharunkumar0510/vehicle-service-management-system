<?php
$host = "localhost"; // MAMP default: localhost
$user = "root";      // MAMP default: root
$pass = "";      // MAMP default password is "root"
$dbname = "vehicle_service";

// Create a connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
