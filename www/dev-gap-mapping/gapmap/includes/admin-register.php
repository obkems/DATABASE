<?php
// includes/admin-register.php
require_once 'db_config.php';

header('Content-Type: application/json');

// Check if any admin already exists (prevents public registration after first admin)
$check_existing = $conn->query("SELECT COUNT(*) as count FROM admins");
$existing_count = $check_existing->fetch_assoc()['count'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['email']) || !isset($data['password']) || !isset($data['full_name'])) {
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit;
}

// If admins already exist, require secret key
if ($existing_count > 0) {
    $secret_key = isset($data['secret_key']) ? $data['secret_key'] : '';
    
    // CHANGE THIS SECRET KEY TO SOMETHING ONLY YOU KNOW!
    if ($secret_key !== 'SuperSecretKey123!') {
        echo json_encode(['success' => false, 'message' => 'Admin registration is closed. Contact super admin.']);
        exit;
    }
}

$email = $conn->real_escape_string($data['email']);
$full_name = $conn->real_escape_string($data['full_name']);
$password = $data['password'];
$role = isset($data['role']) ? $conn->real_escape_string($data['role']) : 'admin';

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email format']);
    exit;
}

// Validate password strength
if (strlen($password) < 8) {
    echo json_encode(['success' => false, 'message' => 'Password must be at least 8 characters']);
    exit;
}

if (!preg_match('/[A-Z]/', $password) || !preg_match('/[a-z]/', $password) || !preg_match('/[0-9]/', $password)) {
    echo json_encode(['success' => false, 'message' => 'Password must contain uppercase, lowercase and numbers']);
    exit;
}

// Check if email already exists
$check = $conn->query("SELECT id FROM admins WHERE email = '$email'");
if ($check->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'Email already registered as admin']);
    exit;
}

// Hash password
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// Check if user exists in users table
$user_id = null;
$user_check = $conn->query("SELECT id FROM users WHERE email = '$email'");
if ($user_check->num_rows > 0) {
    $user = $user_check->fetch_assoc();
    $user_id = $user['id'];
    
    // Update user to be admin
    $conn->query("UPDATE users SET is_admin = TRUE WHERE id = $user_id");
}

// Insert into admins table
$sql = "INSERT INTO admins (user_id, email, password_hash, full_name, role) VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param('issss', $user_id, $email, $password_hash, $full_name, $role);

if ($stmt->execute()) {
    echo json_encode([
        'success' => true, 
        'message' => 'Admin created successfully',
        'admin_id' => $stmt->insert_id
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to create admin: ' . $conn->error]);
}

$stmt->close();
?>