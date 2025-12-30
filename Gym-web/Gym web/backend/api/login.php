<?php
/**
 * User Login API
 * Fitness Pro Gym
 */

// Enable CORS
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

// Start session
session_start();

// Include database config
require_once '../config/database.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'success' => false,
        'message' => 'Only POST method is allowed'
    ]);
    exit;
}

// Get POST data
$data = json_decode(file_get_contents("php://input"), true);

// If data is not JSON, use $_POST
if (!$data) {
    $data = $_POST;
}

// Validate required fields
if (empty($data['login_id']) || empty($data['password'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Email/Phone/Member ID and password are required'
    ]);
    exit;
}

$loginId = sanitize($data['login_id']);
$password = $data['password'];

// Find user by email, phone, or member_id
$stmt = $conn->prepare("SELECT * FROM members WHERE email = ? OR phone = ? OR member_id = ?");
$stmt->bind_param("sss", $loginId, $loginId, $loginId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode([
        'success' => false,
        'message' => 'No account found with this email/phone/member ID'
    ]);
    exit;
}

$user = $result->fetch_assoc();

// Verify password
if (!password_verify($password, $user['password'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Incorrect password'
    ]);
    exit;
}

// Check membership status
if ($user['status'] === 'inactive') {
    echo json_encode([
        'success' => false,
        'message' => 'Your membership is inactive. Please contact support.'
    ]);
    exit;
}

// Check if membership expired
if ($user['membership_end'] && strtotime($user['membership_end']) < time()) {
    // Update status to expired
    $updateStmt = $conn->prepare("UPDATE members SET status = 'expired' WHERE id = ?");
    $updateStmt->bind_param("i", $user['id']);
    $updateStmt->execute();
    
    echo json_encode([
        'success' => false,
        'message' => 'Your membership has expired. Please renew your membership.'
    ]);
    exit;
}

// Set session
$_SESSION['user_id'] = $user['id'];
$_SESSION['member_id'] = $user['member_id'];
$_SESSION['fullname'] = $user['fullname'];
$_SESSION['logged_in'] = true;

// Return success with user data (excluding password)
unset($user['password']);

echo json_encode([
    'success' => true,
    'message' => 'Login successful! Welcome back, ' . $user['fullname'],
    'data' => $user
]);

$stmt->close();
$conn->close();
?>
