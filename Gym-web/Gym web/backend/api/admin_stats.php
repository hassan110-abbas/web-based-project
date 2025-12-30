<?php
/**
 * Admin Dashboard Stats API
 * Fitness Pro Gym
 */

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

require_once '../config/database.php';

// Total members
$totalQuery = $conn->query("SELECT COUNT(*) as count FROM members");
$totalMembers = $totalQuery->fetch_assoc()['count'];

// Active members
$activeQuery = $conn->query("SELECT COUNT(*) as count FROM members WHERE status = 'active'");
$activeMembers = $activeQuery->fetch_assoc()['count'];

// Expired members
$expiredQuery = $conn->query("SELECT COUNT(*) as count FROM members WHERE status = 'expired'");
$expiredMembers = $expiredQuery->fetch_assoc()['count'];

// Pending members
$pendingQuery = $conn->query("SELECT COUNT(*) as count FROM members WHERE status = 'pending'");
$pendingMembers = $pendingQuery->fetch_assoc()['count'];

// Plan distribution
$plans = [
    'basic' => 0,
    'standard' => 0,
    'premium' => 0,
    'annual' => 0
];

$planQuery = $conn->query("SELECT membership_plan, COUNT(*) as count FROM members GROUP BY membership_plan");
while ($row = $planQuery->fetch_assoc()) {
    if (isset($plans[$row['membership_plan']])) {
        $plans[$row['membership_plan']] = (int)$row['count'];
    }
}

// Shift distribution
$shifts = [
    'morning' => 0,
    'afternoon' => 0,
    'evening' => 0
];

$shiftQuery = $conn->query("SELECT preferred_shift, COUNT(*) as count FROM members WHERE preferred_shift IS NOT NULL GROUP BY preferred_shift");
while ($row = $shiftQuery->fetch_assoc()) {
    if (isset($shifts[$row['preferred_shift']])) {
        $shifts[$row['preferred_shift']] = (int)$row['count'];
    }
}

// Goals distribution
$goals = [
    'weightloss' => 0,
    'muscle' => 0,
    'fitness' => 0,
    'strength' => 0,
    'flexibility' => 0
];

$goalsQuery = $conn->query("SELECT fitness_goals, COUNT(*) as count FROM members WHERE fitness_goals IS NOT NULL GROUP BY fitness_goals");
while ($row = $goalsQuery->fetch_assoc()) {
    if (isset($goals[$row['fitness_goals']])) {
        $goals[$row['fitness_goals']] = (int)$row['count'];
    }
}

// Calculate monthly revenue estimate based on active members and their plans
$revenueQuery = $conn->query("SELECT membership_plan, COUNT(*) as count FROM members WHERE status = 'active' GROUP BY membership_plan");
$monthlyRevenue = 0;
$planPrices = [
    'basic' => 3000,
    'standard' => 2400, // 7200/3 months
    'premium' => 2833, // 17000/6 months
    'annual' => 2333 // 28000/12 months
];

while ($row = $revenueQuery->fetch_assoc()) {
    if (isset($planPrices[$row['membership_plan']])) {
        $monthlyRevenue += $planPrices[$row['membership_plan']] * $row['count'];
    }
}

echo json_encode([
    'success' => true,
    'data' => [
        'total_members' => (int)$totalMembers,
        'active_members' => (int)$activeMembers,
        'expired_members' => (int)$expiredMembers,
        'pending_members' => (int)$pendingMembers,
        'monthly_revenue' => $monthlyRevenue,
        'plans' => $plans,
        'shifts' => $shifts,
        'goals' => $goals
    ]
]);

$conn->close();
?>
