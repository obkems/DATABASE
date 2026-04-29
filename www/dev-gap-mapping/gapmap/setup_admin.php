<?php
// setup_admin.php - RUN ONCE THEN DELETE
require_once 'includes/db_config.php';

// Set your desired admin details here
$email = 'admin@example.com';        // Change this
$password = 'admin123';              // Change this
$full_name = 'Super Admin';          // Change this
$role = 'super_admin';

// Hash the password
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// Check if admin already exists
$check = $conn->query("SELECT id FROM admins WHERE email = '$email'");
if ($check->num_rows > 0) {
    die("❌ Admin with email $email already exists. Use a different email or delete the existing admin first.");
}

// Check if user exists in users table
$user_id = null;
$user_check = $conn->query("SELECT id FROM users WHERE email = '$email'");
if ($user_check->num_rows > 0) {
    $user = $user_check->fetch_assoc();
    $user_id = $user['id'];
    $conn->query("UPDATE users SET is_admin = TRUE WHERE id = $user_id");
} else {
    $conn->query("INSERT INTO users (email, is_admin, is_verified) VALUES ('$email', TRUE, TRUE)");
    $user_id = $conn->insert_id;
}

// Insert into admins
$sql = "INSERT INTO admins (user_id, email, password_hash, full_name, role) VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param('issss', $user_id, $email, $password_hash, $full_name, $role);

if ($stmt->execute()) {
    echo "✅ Super admin created successfully!<br>";
    echo "Email: <strong>$email</strong><br>";
    echo "Password: <strong>$password</strong><br>";
    echo "<a href='admin.php'>Go to Admin Login</a>";
} else {
    echo "❌ Error: " . $conn->error;
}

$stmt->close();
$conn->close();
?>