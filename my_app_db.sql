CREATE DATABASE my_app_db;
USE my_app_db
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY, 
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    address TEXT NOT NULL,
    dob DATE NOT NULL,
    qualification VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE user (
    id INT AUTO_INCREMENT PRIMARY KEY, 
    name VARCHAR(100) NOT NULL,
    userId VARCHAR(10) NOT NULL UNIQUE, -- Unique User ID (e.g., ua001)
    phone VARCHAR(10) NOT NULL UNIQUE, -- 10-digit phone number
    address TEXT NOT NULL,
    age INT NOT NULL CHECK (age > 0), -- Age must be greater than 0
    gender ENUM('Male', 'Female', 'Other') NOT NULL, -- Gender options
    aadhaar VARCHAR(12) NOT NULL UNIQUE, -- Unique 12-digit Aadhaar number
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE bill (
    bill_id INT AUTO_INCREMENT PRIMARY KEY, -- Unique ID for each bill
    user_id VARCHAR(10) NOT NULL, -- User ID linking to the user table
    name VARCHAR(100) NOT NULL, -- Name of the user
    milk_litres DECIMAL(10,2) NOT NULL, -- Amount of milk in litres
    animal_type ENUM('Cow', 'Buffalo') NOT NULL, -- Type of animal
    snf DECIMAL(5,2) NOT NULL, -- Solid-Not-Fat percentage
    fat DECIMAL(5,2) NOT NULL, -- Fat percentage
    date_time DATETIME NOT NULL, -- Date and time of the bill
    total_amount DECIMAL(10,2) NOT NULL, -- Total amount for the bill
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP, -- Last updated timestamp
    FOREIGN KEY (user_id) REFERENCES user(userId) -- Foreign key to link with user table
);
