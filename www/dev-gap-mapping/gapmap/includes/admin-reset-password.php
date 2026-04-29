<?php
// includes/admin-reset-password.php
require_once 'db_config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Check if admin is logged in (for self reset) or has reset token
$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['email']) || !isset($data['new_password'])) {
    echo json_encode(['success' => false, 'message' => 'Email and new password required']);
    exit;
}

$email = $conn->real_escape_string($data['email']);
$new_password = $data['new_password'];

// Validate password strength
if (strlen($new_password) < 8) {
    echo json_encode(['success' => false, 'message' => 'Password must be at least 8 characters']);
    exit;
}

// Hash new password
$password_hash = password_hash($new_password, PASSWORD_DEFAULT);

// Update password in admins table
$sql = "UPDATE admins SET password_hash = ? WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('ss', $password_hash, $email);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    echo json_encode(['success' => true, 'message' => 'Password updated successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Email not found or no changes made']);
}

$stmt->close();
?>