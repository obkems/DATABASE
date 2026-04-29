<?php
// includes/admin-change-password.php
require_once 'db_config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['current_password']) || !isset($data['new_password'])) {
    echo json_encode(['success' => false, 'message' => 'Current and new password required']);
    exit;
}

$admin_id = $_SESSION['admin_id'];
$current = $data['current_password'];
$new = $data['new_password'];

// Get current password hash
$sql = "SELECT password_hash FROM admins WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $admin_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Admin not found']);
    exit;
}

$admin = $result->fetch_assoc();

// Verify current password
if (!password_verify($current, $admin['password_hash'])) {
    echo json_encode(['success' => false, 'message' => 'Current password is incorrect']);
    exit;
}

// Validate new password
if (strlen($new) < 8) {
    echo json_encode(['success' => false, 'message' => 'New password must be at least 8 characters']);
    exit;
}

// Hash new password
$new_hash = password_hash($new, PASSWORD_DEFAULT);

// Update password
$update = "UPDATE admins SET password_hash = ? WHERE id = ?";
$update_stmt = $conn->prepare($update);
$update_stmt->bind_param('si', $new_hash, $admin_id);

if ($update_stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Password changed successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to change password']);
}
?>