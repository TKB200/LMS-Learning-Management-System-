<?php
// Database Setup Script - Run this once to create tables

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "lms_db";

// Create connection without selecting database
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if not exists
$sql = "CREATE DATABASE IF NOT EXISTS " . $dbname;
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully\n";
}

// Select database
$conn->select_db($dbname);

// Create Users table
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'student') NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE
)";

if ($conn->query($sql) === TRUE) {
    echo "Users table created successfully\n";
} else {
    echo "Error creating Users table: " . $conn->error . "\n";
}

// Create Assignments table
$sql = "CREATE TABLE IF NOT EXISTS assignments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    deadline DATETIME NOT NULL,
    created_by INT NOT NULL,
    created_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE
)";

if ($conn->query($sql) === TRUE) {
    echo "Assignments table created successfully\n";
} else {
    echo "Error creating Assignments table: " . $conn->error . "\n";
}

// Create Learning Materials table
$sql = "CREATE TABLE IF NOT EXISTS learning_materials (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    file_path VARCHAR(255) NOT NULL,
    file_name VARCHAR(255) NOT NULL,
    uploaded_by INT NOT NULL,
    upload_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE CASCADE
)";

if ($conn->query($sql) === TRUE) {
    echo "Learning Materials table created successfully\n";
} else {
    echo "Error creating Learning Materials table: " . $conn->error . "\n";
}

// Create Student Assignments table (submissions)
$sql = "CREATE TABLE IF NOT EXISTS student_assignments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    assignment_id INT NOT NULL,
    student_id INT NOT NULL,
    file_path VARCHAR(255),
    file_name VARCHAR(255),
    submission_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending', 'submitted', 'graded') DEFAULT 'pending',
    grade DECIMAL(5,2),
    comments TEXT,
    FOREIGN KEY (assignment_id) REFERENCES assignments(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY (assignment_id, student_id)
)";

if ($conn->query($sql) === TRUE) {
    echo "Student Assignments table created successfully\n";
} else {
    echo "Error creating Student Assignments table: " . $conn->error . "\n";
}

// Create Student Progress table
$sql = "CREATE TABLE IF NOT EXISTS student_progress (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    total_assignments INT DEFAULT 0,
    submitted_assignments INT DEFAULT 0,
    graded_assignments INT DEFAULT 0,
    average_grade DECIMAL(5,2) DEFAULT 0,
    last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY (student_id)
)";

if ($conn->query($sql) === TRUE) {
    echo "Student Progress table created successfully\n";
} else {
    echo "Error creating Student Progress table: " . $conn->error . "\n";
}

// Insert default admin user (password: admin123)
$hashed_password = password_hash("admin123", PASSWORD_DEFAULT);
$sql = "INSERT IGNORE INTO users (username, email, password, role, full_name) 
        VALUES ('admin', 'admin@lms.com', '$hashed_password', 'admin', 'Administrator')";

if ($conn->query($sql) === TRUE) {
    echo "Default admin user created (username: admin, password: admin123)\n";
} else {
    echo "Admin user already exists or error: " . $conn->error . "\n";
}

echo "\nDatabase setup completed successfully!";

$conn->close();
?>
