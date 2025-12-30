<?php
/**
 * Database Configuration
 * Fitness Pro Gym - MySQL Connection
 */

// Database credentials
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'fitness_pro_gym');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS);

// Check connection
if ($conn->connect_error) {
    die(json_encode([
        'success' => false,
        'message' => 'Database connection failed: ' . $conn->connect_error
    ]));
}

// Create database if not exists
$sql = "CREATE DATABASE IF NOT EXISTS " . DB_NAME;
if ($conn->query($sql) === FALSE) {
    die(json_encode([
        'success' => false,
        'message' => 'Error creating database: ' . $conn->error
    ]));
}

// Select the database
$conn->select_db(DB_NAME);

// Set charset
$conn->set_charset("utf8mb4");

// Create members table if not exists
$createTable = "CREATE TABLE IF NOT EXISTS members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    fathername VARCHAR(100),
    age INT NOT NULL,
    dob DATE,
    gender ENUM('male', 'female') NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100),
    address TEXT,
    membership_plan ENUM('basic', 'standard', 'premium', 'annual') NOT NULL,
    preferred_shift ENUM('morning', 'afternoon', 'evening'),
    fitness_goals ENUM('weightloss', 'muscle', 'fitness', 'strength', 'flexibility'),
    health_conditions TEXT,
    emergency_contact_name VARCHAR(100),
    emergency_contact_phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    member_id VARCHAR(20) UNIQUE,
    status ENUM('pending', 'active', 'inactive', 'expired') DEFAULT 'pending',
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    membership_start DATE,
    membership_end DATE,
    UNIQUE KEY unique_email (email),
    UNIQUE KEY unique_phone (phone)
)";

if ($conn->query($createTable) === FALSE) {
    die(json_encode([
        'success' => false,
        'message' => 'Error creating table: ' . $conn->error
    ]));
}

// Create admins table if not exists
$createAdminsTable = "CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    role ENUM('super_admin', 'admin', 'manager') DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL
)";

if ($conn->query($createAdminsTable) === FALSE) {
    die(json_encode([
        'success' => false,
        'message' => 'Error creating admins table: ' . $conn->error
    ]));
}

// Create default admin if not exists
$checkAdmin = "SELECT COUNT(*) as count FROM admins WHERE username = 'admin'";
$result = $conn->query($checkAdmin);
$row = $result->fetch_assoc();

if ($row['count'] == 0) {
    // Hash the default password: admin123
    $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
    
    $insertAdmin = "INSERT INTO admins (username, password, fullname, email, role) 
                    VALUES ('admin', '$hashedPassword', 'Administrator', 'admin@fitnesspro.com', 'super_admin')";
    
    $conn->query($insertAdmin);
}

// Create contact_messages table if not exists
$createContactTable = "CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    subject VARCHAR(200),
    message TEXT NOT NULL,
    status ENUM('new', 'read', 'replied') DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($createContactTable) === FALSE) {
    die(json_encode([
        'success' => false,
        'message' => 'Error creating contact table: ' . $conn->error
    ]));
}

// Function to sanitize input
function sanitize($data) {
    global $conn;
    return mysqli_real_escape_string($conn, htmlspecialchars(trim($data)));
}

// Function to generate unique member ID
function generateMemberId() {
    return 'FPG' . date('Y') . str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);
}
?>
