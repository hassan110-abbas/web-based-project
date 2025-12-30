<?php
/**
 * Get Members API
 * Fitness Pro Gym
 */

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

require_once '../config/database.php';

$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 50;
$offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
$status = isset($_GET['status']) ? sanitize($_GET['status']) : null;
$plan = isset($_GET['plan']) ? sanitize($_GET['plan']) : null;
$search = isset($_GET['search']) ? sanitize($_GET['search']) : null;

// Build query
$where = [];
$params = [];
$types = "";

if ($status) {
    $where[] = "status = ?";
    $params[] = $status;
    $types .= "s";
}

if ($plan) {
    $where[] = "membership_plan = ?";
    $params[] = $plan;
    $types .= "s";
}

if ($search) {
    $where[] = "(fullname LIKE ? OR phone LIKE ? OR email LIKE ? OR member_id LIKE ?)";
    $searchParam = "%$search%";
    $params = array_merge($params, [$searchParam, $searchParam, $searchParam, $searchParam]);
    $types .= "ssss";
}

$whereClause = count($where) > 0 ? "WHERE " . implode(" AND ", $where) : "";

// Get total count
$countSql = "SELECT COUNT(*) as total FROM members $whereClause";
if (count($params) > 0) {
    $countStmt = $conn->prepare($countSql);
    $countStmt->bind_param($types, ...$params);
    $countStmt->execute();
    $totalResult = $countStmt->get_result();
} else {
    $totalResult = $conn->query($countSql);
}
$total = $totalResult->fetch_assoc()['total'];

// Get members
$sql = "SELECT * FROM members $whereClause ORDER BY registration_date DESC LIMIT ? OFFSET ?";
$params[] = $limit;
$params[] = $offset;
$types .= "ii";

$stmt = $conn->prepare($sql);
if (count($params) > 0) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

$members = [];
while ($row = $result->fetch_assoc()) {
    // Remove password
    unset($row['password']);
    
    // Calculate days remaining
    if ($row['membership_end']) {
        $row['days_remaining'] = max(0, floor((strtotime($row['membership_end']) - time()) / (60 * 60 * 24)));
    } else {
        $row['days_remaining'] = 0;
    }
    
    $members[] = $row;
}

echo json_encode([
    'success' => true,
    'total' => (int)$total,
    'data' => $members
]);

$stmt->close();
$conn->close();
?>
