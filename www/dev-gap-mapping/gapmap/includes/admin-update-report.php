<?php
// includes/admin-update-report.php
require_once 'db_config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['report_id']) || !isset($data['status'])) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

$report_id = intval($data['report_id']);
$status = $conn->real_escape_string($data['status']);

if (!in_array($status, ['verified', 'rejected'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid status']);
    exit;
}

$sql = "UPDATE reports SET status = ? WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('si', $status, $report_id);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Report updated successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to update report']);
}

$stmt->close();
?>