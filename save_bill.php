<?php
// Save Bill in MySQL Database

// Set the content type to JSON
header('Content-Type: application/json');

// Get the JSON data from the request
$data = json_decode(file_get_contents('php://input'), true);

// Extract bill data from the JSON payload
$userId = $data['userId'];
$name = $data['name'];
$milkLitres = $data['milkLitres'];
$animalType = $data['animalType'];
$snf = $data['snf'];
$fat = $data['fat'];
$dateTime = $data['dateTime'];
$totalAmount = $data['totalAmount'];

// Create a connection to the database (modify with your database credentials)
$servername = "localhost";
$username = "root";
$password = ""; // Assuming no password for local MySQL setup
$dbname = "my_app_db";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check if the connection was successful
if ($conn->connect_error) {
    die(json_encode(['status' => 'error', 'message' => 'Connection failed: ' . $conn->connect_error]));
}

// Prepare the SQL query to upsert the bill data
$sql = "
INSERT INTO bill (user_id, name, milk_litres, animal_type, snf, fat, date_time, total_amount) 
VALUES (?, ?, ?, ?, ?, ?, ?, ?)
ON DUPLICATE KEY UPDATE 
    name = VALUES(name),
    milk_litres = VALUES(milk_litres),
    animal_type = VALUES(animal_type),
    snf = VALUES(snf),
    fat = VALUES(fat),
    date_time = VALUES(date_time),
    total_amount = VALUES(total_amount),
    updated_at = CURRENT_TIMESTAMP
";

$stmt = $conn->prepare($sql);

// Bind the parameters to the prepared statement
$stmt->bind_param("ssdsdssd", $userId, $name, $milkLitres, $animalType, $snf, $fat, $dateTime, $totalAmount);

// Execute the query
if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Bill saved/updated successfully']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Failed to save/update bill: ' . $stmt->error]);
}

// Close the connection
$stmt->close();
$conn->close();
?>
