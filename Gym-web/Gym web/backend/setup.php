<?php
/**
 * Database Setup Script
 * Run this once to initialize the database
 */

// Database credentials
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'fitness_pro_gym';

// Create connection
$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<h2>Fitness Pro Gym - Database Setup</h2>";

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS " . $dbname;
if ($conn->query($sql) === TRUE) {
    echo "<p style='color: green;'>✓ Database created successfully</p>";
} else {
    echo "<p style='color: red;'>✗ Error creating database: " . $conn->error . "</p>";
}

// Select database
$conn->select_db($dbname);

// Create members table
$createMembers = "CREATE TABLE IF NOT EXISTS members (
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

if ($conn->query($createMembers) === TRUE) {
    echo "<p style='color: green;'>✓ Members table created successfully</p>";
} else {
    echo "<p style='color: red;'>✗ Error creating members table: " . $conn->error . "</p>";
}

// Create admins table
$createAdmins = "CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    role ENUM('super_admin', 'admin', 'manager') DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL
)";

if ($conn->query($createAdmins) === TRUE) {
    echo "<p style='color: green;'>✓ Admins table created successfully</p>";
} else {
    echo "<p style='color: red;'>✗ Error creating admins table: " . $conn->error . "</p>";
}

// Create contact_messages table
$createContact = "CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    subject VARCHAR(200),
    message TEXT NOT NULL,
    status ENUM('new', 'read', 'replied') DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($createContact) === TRUE) {
    echo "<p style='color: green;'>✓ Contact messages table created successfully</p>";
} else {
    echo "<p style='color: red;'>✗ Error creating contact table: " . $conn->error . "</p>";
}

// Check if admin exists
$checkAdmin = "SELECT COUNT(*) as count FROM admins WHERE username = 'admin'";
$result = $conn->query($checkAdmin);
$row = $result->fetch_assoc();

if ($row['count'] == 0) {
    // Create default admin
    $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
    
    $insertAdmin = "INSERT INTO admins (username, password, fullname, email, role) 
                    VALUES ('admin', ?, 'Administrator', 'admin@fitnesspro.com', 'super_admin')";
    
    $stmt = $conn->prepare($insertAdmin);
    $stmt->bind_param("s", $hashedPassword);
    
    if ($stmt->execute()) {
        echo "<p style='color: green;'>✓ Default admin created successfully</p>";
        echo "<p><strong>Admin Credentials:</strong></p>";
        echo "<p>Username: <strong>admin</strong></p>";
        echo "<p>Password: <strong>admin123</strong></p>";
    } else {
        echo "<p style='color: red;'>✗ Error creating admin: " . $conn->error . "</p>";
    }
    
    $stmt->close();
} else {
    echo "<p style='color: orange;'>⚠ Admin already exists</p>";
    echo "<p><strong>Admin Credentials:</strong></p>";
    echo "<p>Username: <strong>admin</strong></p>";
    echo "<p>Password: <strong>admin123</strong></p>";
}

// Add some sample members for testing
$checkMembers = "SELECT COUNT(*) as count FROM members";
$result = $conn->query($checkMembers);
$row = $result->fetch_assoc();

if ($row['count'] == 0) {
    echo "<br><p style='color: blue;'>Adding sample data...</p>";
    
    $sampleMembers = [
        ['John Smith', 'Robert Smith', 28, '1997-03-15', 'male', '0300-1234567', 'john@example.com', 'Karachi', 'premium', 'morning', 'muscle', '', 'Jane Smith', '0300-7654321', 'FPG20250001', 'active', '2025-01-01', '2025-07-01'],
        ['Sarah Ahmed', 'Ahmed Ali', 25, '2000-06-20', 'female', '0301-2345678', 'sarah@example.com', 'Lahore', 'standard', 'evening', 'weightloss', '', 'Ali Ahmed', '0301-8765432', 'FPG20250002', 'active', '2025-01-15', '2025-04-15'],
        ['Ali Khan', 'Khan Sahib', 32, '1993-09-10', 'male', '0302-3456789', 'ali@example.com', 'Islamabad', 'basic', 'afternoon', 'fitness', '', 'Fatima Khan', '0302-9876543', 'FPG20250003', 'active', '2025-02-01', '2025-03-01']
    ];
    
    foreach ($sampleMembers as $member) {
        $hashedPass = password_hash('member123', PASSWORD_DEFAULT);
        $sql = "INSERT INTO members (fullname, fathername, age, dob, gender, phone, email, address, membership_plan, preferred_shift, fitness_goals, health_conditions, emergency_contact_name, emergency_contact_phone, member_id, status, membership_start, membership_end, password) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssisssssssssssssss", 
            $member[0], $member[1], $member[2], $member[3], $member[4], 
            $member[5], $member[6], $member[7], $member[8], $member[9], 
            $member[10], $member[11], $member[12], $member[13], $member[14], 
            $member[15], $member[16], $member[17], $hashedPass
        );
        
        $stmt->execute();
        $stmt->close();
    }
    
    echo "<p style='color: green;'>✓ Sample members added successfully</p>";
}

$conn->close();

echo "<br><hr>";
echo "<h3 style='color: green;'>Setup Complete! ✓</h3>";
echo "<p><a href='../admin-login.html' style='background: #ff4d4d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Go to Admin Login</a></p>";
echo "<p><a href='../index.html' style='background: #ff4d4d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-left: 10px;'>Go to Website</a></p>";
?>

<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    max-width: 800px;
    margin: 50px auto;
    padding: 20px;
    background: #0a0a0a;
    color: #fff;
}
h2 {
    color: #ff4d4d;
    border-bottom: 2px solid #ff4d4d;
    padding-bottom: 10px;
}
p {
    padding: 5px 10px;
    margin: 5px 0;
    border-left: 3px solid #333;
}
</style>
