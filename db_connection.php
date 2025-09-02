<?php
$servername = "localhost"; // Use your database server
$username = "root"; // Your MySQL username
$password = ""; // Your MySQL password
$dbname = "my_app_db"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
