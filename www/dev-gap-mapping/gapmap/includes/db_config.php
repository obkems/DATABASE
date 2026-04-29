<?php
// includes/db_config.php
date_default_timezone_set('Africa/Accra');

// Only start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); // <-- CHANGE TO YOUR MYSQL PASSWORD (empty for Laragon default)
define('DB_NAME', 'dev_gap_mapping');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Database connection failed']));
}

// Use utf8 (not utf8mb4) for older MySQL
$conn->set_charset('utf8');

define('UPLOAD_DIR', dirname(__DIR__) . '/uploads/');
if (!file_exists(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0777, true);
}

// Helper function to check if current user is admin
function isAdmin() {
    return isset($_SESSION['admin_id']) || 
           (isset($_SESSION['user_id']) && isset($_SESSION['is_admin']) && $_SESSION['is_admin']);
}

// Helper function to require admin access
function requireAdmin() {
    if (!isAdmin()) {
        header('Content-Type: application/json');
        die(json_encode(['success' => false, 'message' => 'Unauthorized. Admin access required.']));
    }
}
?>