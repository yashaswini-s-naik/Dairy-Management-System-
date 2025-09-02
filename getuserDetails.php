
<?php
// Database connection settings
$servername = "localhost";
$username = "root"; // Replace with your actual MySQL username
$password = "";     // Replace with your actual MySQL password
$dbname = "my_app_db"; // Replace with your actual database name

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

// Check if userId is empty
if (empty($userId)) {
    echo json_encode([
        'success' => false,
        'message' => 'User ID is required.'
    ]);
    exit;
}

// Prepare the SQL query to fetch user details
$query = "SELECT name, userId, phone, address, age, aadhaar FROM user WHERE userId = ?";
$stmt = $conn->prepare($query);

// Check for errors in preparing the statement
if (!$stmt) {
    echo json_encode([
        'success' => false,
        'message' => 'SQL error: ' . $conn->error
    ]);
    exit;
}

$stmt->bind_param("s", $userId); // Assuming userId is a string (adjust if needed)

// Execute the query
$stmt->execute();

// Get the result
$result = $stmt->get_result();

// Check if a user was found
if ($result->num_rows > 0) {
    // Fetch the user details
    $user = $result->fetch_assoc();
    echo json_encode([
        'success' => true,
        'user' => $user
    ]);
} else {
    // If no user is found
    echo json_encode([
        'success' => false,
        'message' => 'User not found.'
    ]);
}

// Close the statement and connection
$stmt->close();
$conn->close();
?>