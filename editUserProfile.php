<?php
// Database connection settings
$servername = "localhost";
$username = "root"; 
$password = "";     
$dbname = "my_app_db"; 

// Create a connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check if the connection was successful
if ($conn->connect_error) {
    echo json_encode([
        'success' => false,
        'message' => 'Connection failed: ' . $conn->connect_error
    ]);
    exit;
}

// Get POST data
$userId = isset($_POST['userId']) ? $_POST['userId'] : '';
$name = isset($_POST['name']) ? $_POST['name'] : '';
$phone = isset($_POST['phone']) ? $_POST['phone'] : '';
$address = isset($_POST['address']) ? $_POST['address'] : '';
$age = isset($_POST['age']) ? $_POST['age'] : '';
$aadhaar = isset($_POST['aadhaar']) ? $_POST['aadhaar'] : '';

// Validate input
if (empty($userId) || empty($name) || empty($phone) || empty($address) || empty($age) || empty($aadhaar)) {
    echo json_encode([
        'success' => false,
        'message' => 'All fields are required.'
    ]);
    exit;
}

// Prepare SQL query to update user details
$query = "UPDATE user SET name = ?, phone = ?, address = ?, age = ?, aadhaar = ? WHERE userId = ?";
$stmt = $conn->prepare($query);

// Check for errors in preparing the statement
if (!$stmt) {
    echo json_encode([
        'success' => false,
        'message' => 'SQL error: ' . $conn->error
    ]);
    exit;
}

$stmt->bind_param("ssssss", $name, $phone, $address, $age, $aadhaar, $userId);

// Execute the query
if ($stmt->execute()) {
    echo json_encode([
        'success' => true,
        'message' => 'User profile updated successfully.'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Failed to update profile. Please try again later.'
    ]);
}

// Close the statement and connection
$stmt->close();
$conn->close();
?>
