<?php
// Database connection
$host = "localhost";
$username = "root"; // Default WAMP username
$password = ""; // Default WAMP password
$dbname = "my_app_db"; // Replace with your database name

$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die(json_encode([
        "success" => false,
        "message" => "Database connection failed: " . $conn->connect_error,
    ]));
}

// Retrieve JSON data from POST request
$data = json_decode(file_get_contents("php://input"), true);

// Validate data before inserting
if (
    isset($data["name"], $data["userId"], $data["phone"], $data["address"], 
          $data["age"], $data["gender"], $data["aadhaar"])
) {
    $name = $conn->real_escape_string($data["name"]);
    $userId = $conn->real_escape_string($data["userId"]);
    $phone = $conn->real_escape_string($data["phone"]);
    $address = $conn->real_escape_string($data["address"]);
    $age = (int)$data["age"];
    $gender = $conn->real_escape_string($data["gender"]);
    $aadhaar = $conn->real_escape_string($data["aadhaar"]);

    // Validation rules
    $phonePattern = "/^[0-9]{10}$/"; // 10-digit phone number
    $aadhaarPattern = "/^[0-9]{12}$/"; // 12-digit Aadhaar number
    $userIdPattern = "/^[A-Za-z]{2}[0-9]{3}$/"; // Two letters followed by three digits (e.g., ua001)

    if (!preg_match($phonePattern, $phone)) {
        echo json_encode([
            "success" => false,
            "message" => "Invalid phone number. Please enter a 10-digit number.",
        ]);
        exit;
    }

    if (!preg_match($aadhaarPattern, $aadhaar)) {
        echo json_encode([
            "success" => false,
            "message" => "Invalid Aadhaar number. Please enter a 12-digit number.",
        ]);
        exit;
    }

    if (!preg_match($userIdPattern, $userId)) {
        echo json_encode([
            "success" => false,
            "message" => "Invalid User ID. It should be two letters followed by three digits (e.g., ua001).",
        ]);
        exit;
    }

    if ($age < 1) {
        echo json_encode([
            "success" => false,
            "message" => "Invalid age. Please enter a valid age.",
        ]);
        exit;
    }

    // Insert query
    $sql = "INSERT INTO user (name, userId, phone, address, age, gender, aadhaar) 
            VALUES ('$name', '$userId', '$phone', '$address', $age, '$gender', '$aadhaar')";

    if ($conn->query($sql) === TRUE) {
        echo json_encode([
            "success" => true,
            "message" => "User registered successfully.",
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Error: " . $conn->error,
        ]);
    }
} else {
    echo json_encode([
        "success" => false,
        "message" => "Invalid input data. Please check your inputs.",
    ]);
}

// Close connection
$conn->close();
?>
