<?php
/**
 * Get Member Details API
 * Fitness Pro Gym
 */

// Enable CORS
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

// Include database config
require_once '../config/database.php';

// Only allow GET requests
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    echo json_encode([
        'success' => false,
        'message' => 'Only GET method is allowed'
    ]);
    exit;
}

// Get member ID from query string
if (empty($_GET['member_id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Member ID is required'
    ]);
    exit;
}

$memberId = sanitize($_GET['member_id']);

// Find member
$stmt = $conn->prepare("SELECT * FROM members WHERE member_id = ?");
$stmt->bind_param("s", $memberId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Member not found'
    ]);
    exit;
}

$member = $result->fetch_assoc();

// Remove password from response
unset($member['password']);

// Calculate days remaining
$daysRemaining = 0;
if ($member['membership_end']) {
    $daysRemaining = max(0, floor((strtotime($member['membership_end']) - time()) / (60 * 60 * 24)));
}

$member['days_remaining'] = $daysRemaining;

echo json_encode([
    'success' => true,
    'data' => $member
]);

$stmt->close();
$conn->close();
?>
