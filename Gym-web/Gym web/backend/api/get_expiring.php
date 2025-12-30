<?php
/**
 * Get Expiring Memberships API
 * Fitness Pro Gym
 */

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

require_once '../config/database.php';

// Get members expiring in next 7 days
$days = isset($_GET['days']) ? (int)$_GET['days'] : 7;

$sql = "SELECT id, fullname, member_id, phone, membership_end,
        DATEDIFF(membership_end, CURDATE()) as days_remaining
        FROM members 
        WHERE status = 'active' 
        AND membership_end IS NOT NULL 
        AND membership_end BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL ? DAY)
        ORDER BY membership_end ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $days);
$stmt->execute();
$result = $stmt->get_result();

$members = [];
while ($row = $result->fetch_assoc()) {
    $members[] = $row;
}

echo json_encode([
    'success' => true,
    'data' => $members
]);

$stmt->close();
$conn->close();
?>
