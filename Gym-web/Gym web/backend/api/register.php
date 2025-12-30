<?php
/**
 * User Registration API
 * Fitness Pro Gym
 */

// Enable CORS
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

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
$required = ['fullname', 'age', 'gender', 'phone', 'plan', 'password'];
$missing = [];

foreach ($required as $field) {
    if (empty($data[$field])) {
        $missing[] = $field;
    }
}

if (!empty($missing)) {
    echo json_encode([
        'success' => false,
        'message' => 'Missing required fields: ' . implode(', ', $missing)
    ]);
    exit;
}

// Check if email or phone already exists
$checkEmail = "";
if (!empty($data['email'])) {
    $email = sanitize($data['email']);
    $checkEmail = $conn->prepare("SELECT id FROM members WHERE email = ?");
    $checkEmail->bind_param("s", $email);
    $checkEmail->execute();
    if ($checkEmail->get_result()->num_rows > 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Email already registered'
        ]);
        exit;
    }
}

$phone = sanitize($data['phone']);
$checkPhone = $conn->prepare("SELECT id FROM members WHERE phone = ?");
$checkPhone->bind_param("s", $phone);
$checkPhone->execute();
if ($checkPhone->get_result()->num_rows > 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Phone number already registered'
    ]);
    exit;
}

// Validate password
if (strlen($data['password']) < 6) {
    echo json_encode([
        'success' => false,
        'message' => 'Password must be at least 6 characters long'
    ]);
    exit;
}

// Hash password
$hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);

// Generate member ID
$memberId = generateMemberId();

// Make sure member ID is unique
$checkId = $conn->prepare("SELECT id FROM members WHERE member_id = ?");
$checkId->bind_param("s", $memberId);
$checkId->execute();
while ($checkId->get_result()->num_rows > 0) {
    $memberId = generateMemberId();
    $checkId->execute();
}

// Calculate membership dates
$startDate = date('Y-m-d');
$endDate = '';

switch ($data['plan']) {
    case 'basic':
        $endDate = date('Y-m-d', strtotime('+1 month'));
        break;
    case 'standard':
        $endDate = date('Y-m-d', strtotime('+3 months'));
        break;
    case 'premium':
        $endDate = date('Y-m-d', strtotime('+6 months'));
        break;
    case 'annual':
        $endDate = date('Y-m-d', strtotime('+1 year'));
        break;
}

// Prepare data
$fullname = sanitize($data['fullname']);
$fathername = !empty($data['fathername']) ? sanitize($data['fathername']) : null;
$age = (int)$data['age'];
$dob = !empty($data['dob']) ? sanitize($data['dob']) : null;
$gender = sanitize($data['gender']);
$email = !empty($data['email']) ? sanitize($data['email']) : null;
$address = !empty($data['address']) ? sanitize($data['address']) : null;
$plan = sanitize($data['plan']);
$shift = !empty($data['shift']) ? sanitize($data['shift']) : null;
$goals = !empty($data['goals']) ? sanitize($data['goals']) : null;
$health = !empty($data['health']) ? sanitize($data['health']) : null;
$emergencyName = !empty($data['emergency_name']) ? sanitize($data['emergency_name']) : null;
$emergencyPhone = !empty($data['emergency_phone']) ? sanitize($data['emergency_phone']) : null;

// Insert into database
$stmt = $conn->prepare("INSERT INTO members (
    fullname, fathername, age, dob, gender, phone, email, address,
    membership_plan, preferred_shift, fitness_goals, health_conditions,
    emergency_contact_name, emergency_contact_phone, password, member_id,
    status, membership_start, membership_end
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'active', ?, ?)");

$stmt->bind_param(
    "ssisssssssssssssss",
    $fullname, $fathername, $age, $dob, $gender, $phone, $email, $address,
    $plan, $shift, $goals, $health, $emergencyName, $emergencyPhone,
    $hashedPassword, $memberId, $startDate, $endDate
);

if ($stmt->execute()) {
    echo json_encode([
        'success' => true,
        'message' => 'Registration successful! Welcome to Fitness Pro Gym.',
        'data' => [
            'member_id' => $memberId,
            'fullname' => $fullname,
            'email' => $email,
            'phone' => $phone,
            'plan' => $plan,
            'membership_start' => $startDate,
            'membership_end' => $endDate
        ]
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Registration failed: ' . $stmt->error
    ]);
}

$stmt->close();
$conn->close();
?>
