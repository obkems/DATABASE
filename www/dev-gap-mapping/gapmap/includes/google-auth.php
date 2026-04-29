<?php
// includes/google-auth.php - CORRECT VERSION for regular users
require_once 'db_config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['email'])) {
    echo json_encode(['success' => false, 'message' => 'Email is required']);
    exit;
}

$email = $conn->real_escape_string($data['email']);

// Validate Gmail (compatible with older PHP)
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || substr($email, -10) !== '@gmail.com') {
    echo json_encode(['success' => false, 'message' => 'Please use a valid Gmail address']);
    exit;
}

// Check if user exists
$sql = "SELECT id, email FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    $update = "UPDATE users SET last_login = NOW() WHERE id = ?";
    $update_stmt = $conn->prepare($update);
    $update_stmt->bind_param('i', $user['id']);
    $update_stmt->execute();
    $update_stmt->close();
} else {
    $insert = "INSERT INTO users (email, is_verified, last_login) VALUES (?, TRUE, NOW())";
    $insert_stmt = $conn->prepare($insert);
    $insert_stmt->bind_param('s', $email);
    $insert_stmt->execute();
    $user_id = $insert_stmt->insert_id;
    $insert_stmt->close();
    
    $user = ['id' => $user_id, 'email' => $email];
}

$stmt->close();

$_SESSION['user_id'] = $user['id'];
$_SESSION['user_email'] = $user['email'];

echo json_encode([
    'success' => true,
    'message' => 'Authentication successful',
    'user' => [
        'id' => $user['id'],
        'email' => $user['email']
    ]
]);
?>