<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Check if the user_id is provided
if (!isset($_GET['user_id'])) {
    echo json_encode(['error' => 'User ID is required.']);
    exit;
}

// Get the user_id from the request
$user_id = $_GET['user_id'];

// Database connection settings
$host = 'localhost';
$db = 'my_app_db'; // Replace with your database name
$user = 'root';    // Replace with your database username
$pass = '';        // Replace with your database password

try {
    // Create a PDO instance for the database connection
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // SQL query to fetch all data for the given user_id from the `bill` table
    $query = "SELECT date_time, milk_litres, total_amount FROM bill WHERE user_id = :user_id ORDER BY date_time ASC";

    // Prepare and execute the query
    $stmt = $pdo->prepare($query);
    $stmt->execute([':user_id' => $user_id]);

    // Fetch the results
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Return JSON response
    echo json_encode([
        'data' => $result
    ]);

} catch (PDOException $e) {
    // Handle database errors
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    exit;
}
?>
