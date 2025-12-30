<?php
/**
 * Check Admin Password - Debug Script
 */

$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'fitness_pro_gym';

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<h2>Admin Password Check</h2>";
echo "<style>body{font-family:Arial;padding:20px;background:#0a0a0a;color:#fff;}</style>";

// Get admin from database
$result = $conn->query("SELECT * FROM admins WHERE username = 'admin'");

if ($result->num_rows > 0) {
    $admin = $result->fetch_assoc();
    
    echo "<p><strong>Admin found in database:</strong></p>";
    echo "<p>Username: " . $admin['username'] . "</p>";
    echo "<p>Email: " . $admin['email'] . "</p>";
    echo "<p>Role: " . $admin['role'] . "</p>";
    echo "<p>Password Hash: " . substr($admin['password'], 0, 50) . "...</p>";
    
    // Test password verification
    $testPassword = 'admin123';
    
    echo "<br><p><strong>Testing password: admin123</strong></p>";
    
    if (password_verify($testPassword, $admin['password'])) {
        echo "<p style='color:green;'>✓ Password verification SUCCESS!</p>";
    } else {
        echo "<p style='color:red;'>✗ Password verification FAILED!</p>";
        
        // Try to reset password
        echo "<br><p>Attempting to reset password...</p>";
        
        $newHash = password_hash('admin123', PASSWORD_DEFAULT);
        $updateSql = "UPDATE admins SET password = ? WHERE username = 'admin'";
        $stmt = $conn->prepare($updateSql);
        $stmt->bind_param("s", $newHash);
        
        if ($stmt->execute()) {
            echo "<p style='color:green;'>✓ Password reset successfully!</p>";
            echo "<p>New hash: " . substr($newHash, 0, 50) . "...</p>";
            
            // Verify new password
            if (password_verify('admin123', $newHash)) {
                echo "<p style='color:green;'>✓ New password verified successfully!</p>";
                echo "<p><strong>Now try logging in with:</strong></p>";
                echo "<p>Username: <strong>admin</strong></p>";
                echo "<p>Password: <strong>admin123</strong></p>";
            }
        } else {
            echo "<p style='color:red;'>✗ Failed to reset password</p>";
        }
        
        $stmt->close();
    }
} else {
    echo "<p style='color:red;'>✗ Admin not found in database!</p>";
    
    // Create admin
    echo "<br><p>Creating admin...</p>";
    
    $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
    $insertSql = "INSERT INTO admins (username, password, fullname, email, role) 
                  VALUES ('admin', ?, 'Administrator', 'admin@fitnesspro.com', 'super_admin')";
    
    $stmt = $conn->prepare($insertSql);
    $stmt->bind_param("s", $hashedPassword);
    
    if ($stmt->execute()) {
        echo "<p style='color:green;'>✓ Admin created successfully!</p>";
        echo "<p><strong>Login with:</strong></p>";
        echo "<p>Username: <strong>admin</strong></p>";
        echo "<p>Password: <strong>admin123</strong></p>";
    } else {
        echo "<p style='color:red;'>✗ Error: " . $conn->error . "</p>";
    }
    
    $stmt->close();
}

$conn->close();

echo "<br><hr>";
echo "<p><a href='../admin-login.html' style='background:#ff4d4d;color:#fff;padding:10px 20px;text-decoration:none;border-radius:5px;display:inline-block;'>Go to Admin Login</a></p>";
?>
