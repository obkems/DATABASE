<?php
// includes/admin-auth.php
require_once 'db_config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['email']) || !isset($data['password'])) {
    echo json_encode(['success' => false, 'message' => 'Email and password required']);
    exit;
}

$email = $conn->real_escape_string($data['email']);
$password = $data['password'];

// Check admins table
$sql = "SELECT a.*, u.is_admin as user_is_admin 
        FROM admins a 
        LEFT JOIN users u ON a.user_id = u.id 
        WHERE a.email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $admin = $result->fetch_assoc();
    
    if (password_verify($password, $admin['password_hash'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_email'] = $admin['email'];
        $_SESSION['admin_name'] = $admin['full_name'];
        $_SESSION['admin_role'] = $admin['role'];
        $_SESSION['is_admin'] = true;
        
        if ($admin['user_id']) {
            $_SESSION['user_id'] = $admin['user_id'];
        }
        
        // Update last login
        $update = "UPDATE admins SET last_login = NOW() WHERE id = ?";
        $update_stmt = $conn->prepare($update);
        $update_stmt->bind_param('i', $admin['id']);
        $update_stmt->execute();
        $update_stmt->close();
        
        echo json_encode([
            'success' => true,
            'message' => 'Login successful',
            'admin' => [
                'id' => $admin['id'],
                'email' => $admin['email'],
                'name' => $admin['full_name'],
                'role' => $admin['role']
            ]
        ]);
        exit;
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid password']);
        exit;
    }
}

echo json_encode(['success' => false, 'message' => 'Admin not found']);
?>