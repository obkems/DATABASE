<?php
// includes/admin-get-stats.php
require_once 'db_config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$stats = [];

// Pending reports
$result = $conn->query("SELECT COUNT(*) as count FROM reports WHERE status = 'pending'");
$stats['pending'] = $result->fetch_assoc()['count'];

// Verified reports
$result = $conn->query("SELECT COUNT(*) as count FROM reports WHERE status = 'verified'");
$stats['verified'] = $result->fetch_assoc()['count'];

// Rejected reports
$result = $conn->query("SELECT COUNT(*) as count FROM reports WHERE status = 'rejected'");
$stats['rejected'] = $result->fetch_assoc()['count'];

// Total users
$result = $conn->query("SELECT COUNT(*) as count FROM users");
$stats['users'] = $result->fetch_assoc()['count'];

echo json_encode(['success' => true, 'stats' => $stats]);
?>