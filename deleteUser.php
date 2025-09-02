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

// Get the User ID from the query string
$userId = isset($_GET['userId']) ? $_GET['userId'] : '';

// Validate input
if (empty($userId)) {
    echo json_encode([
        'success' => false,
        'message' => 'User ID is required.'
    ]);
    exit;
}

// Prepare SQL query to delete the user
$query = "DELETE FROM user WHERE userId = ?";
$stmt = $conn->prepare($query);

// Check for errors in preparing the statement
if (!$stmt) {
    echo json_encode([
        'success' => false,
        'message' => 'SQL error: ' . $conn->error
    ]);
    exit;
}

$stmt->bind_param("s", $userId);

// Execute the query
if ($stmt->execute()) {
    echo json_encode([
        'success' => true,
        'message' => 'User deleted successfully.'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Failed to delete user.'
    ]);
}

// Close the statement and connection
$stmt->close();
$conn->close();
?>
