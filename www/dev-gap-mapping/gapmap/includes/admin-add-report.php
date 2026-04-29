<?php
// includes/admin-add-report.php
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

if (!isset($data['indicator']) || !isset($data['location']) || !isset($data['description'])) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

$indicator = $conn->real_escape_string($data['indicator']);
$location = $conn->real_escape_string($data['location']);
$description = $conn->real_escape_string($data['description']);
$admin_id = $_SESSION['admin_id'];

$sql = "INSERT INTO reports (user_id, indicator, description, location_text, status) 
        VALUES (?, ?, ?, ?, 'verified')";
$stmt = $conn->prepare($sql);
$stmt->bind_param('isss', $admin_id, $indicator, $description, $location);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Report added successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to add report']);
}

$stmt->close();
?>