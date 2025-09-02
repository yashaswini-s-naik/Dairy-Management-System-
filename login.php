<?php
session_start();  // Start the session to store login status

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "my_app_db";  // Replace with your database name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check for database connection error
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['loginEmail']);
    $password = mysqli_real_escape_string($conn, $_POST['loginPassword']);

    // Query to get the admin details based on email
    $sql = "SELECT * FROM admins WHERE email = '$email' LIMIT 1";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Fetch the admin's data
        $row = $result->fetch_assoc();
        $storedPasswordHash = $row['password'];  // The hashed password stored in DB

        // Verify the entered password against the stored hash
        if (password_verify($password, $storedPasswordHash)) {
            // Password is correct, start a session and redirect to the dashboard
            $_SESSION['admin_id'] = $row['id'];  // Store admin id in session for later use
            echo json_encode(["status" => "success"]);
            exit();  // Ensure no further code is executed
        } else {
            // Incorrect password
            echo json_encode(["status" => "error", "message" => "Invalid credentials. Please try again."]);
        }
    } else {
        // Admin not found
        echo json_encode(["status" => "error", "message" => "No admin found with this email."]);
    }

    // Close the database connection
    $conn->close();
} else {
    // If form is not submitted, show the login page
    ?>
    <!-- Link to your admin login HTML file -->
    <a href="adminDashboard.html">Go to Admin Login Page</a>
    <?php
}
?>
