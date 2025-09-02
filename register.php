<?php
// Step 1: Database connection
$servername = "localhost";
$username = "root"; // default username for WAMP is 'root'
$password = ""; // default password for WAMP is empty
$dbname = "my_app_db"; // Replace with your database name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check if the connection is successful
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Step 2: Capture and sanitize form data
$name = mysqli_real_escape_string($conn, $_POST['name']);
$phone = mysqli_real_escape_string($conn, $_POST['phone']);
$address = mysqli_real_escape_string($conn, $_POST['address']);
$dob = mysqli_real_escape_string($conn, $_POST['dob']);
$qualification = mysqli_real_escape_string($conn, $_POST['qualification']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$password = mysqli_real_escape_string($conn, $_POST['password']);
$hashedPassword = password_hash($password, PASSWORD_DEFAULT); // Hash the password for security

// Step 3: Check if email already exists
$sql_check_email = "SELECT * FROM admins WHERE email = '$email'";
$result = $conn->query($sql_check_email);

if ($result->num_rows > 0) {
    // Email already exists
    echo json_encode(['success' => false, 'message' => 'Email already registered. Please use a different email.']);
    exit();
}

// Step 4: Insert into database if email does not exist
$sql = "INSERT INTO admins (name, phone, address, dob, qualification, email, password) 
        VALUES ('$name', '$phone', '$address', '$dob', '$qualification', '$email', '$hashedPassword')";

if ($conn->query($sql) === TRUE) {
    // Step 5: Return success response
    echo json_encode(['success' => true, 'message' => 'Registration successful!']);
    exit();
} else {
    // Step 6: Return error response
    echo json_encode(['success' => false, 'message' => 'Error: ' . $conn->error]);
}

// Step 7: Close the database connection
$conn->close();
?>
