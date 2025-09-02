<?php
// deleteMilkRate.php

// Include the database connection
include 'db_connection.php';

// Set content type to JSON
header('Content-Type: application/json');

// Ensure the database connection is successful
if (!$conn) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed: ' . mysqli_connect_error()]);
    exit;
}

// Step 1: Prepare the SQL query to delete the current milk price
$sql = "DELETE FROM milkrate WHERE id = (SELECT id FROM milkrate ORDER BY id DESC LIMIT 1)";

if (mysqli_query($conn, $sql)) {
    echo json_encode(['success' => true, 'message' => 'Milk price deleted successfully.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to delete milk price.']);
}

// Close the connection
mysqli_close($conn);
?>
