<?php
// reset_password.php - USE ONCE THEN DELETE FOR SECURITY
require_once 'includes/db_config.php';

// CHANGE THIS SECRET KEY TO SOMETHING ONLY YOU KNOW!
define('RESET_SECRET', '1234');

// If not submitted via POST, show a simple form
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Admin Password Reset</title>
        <style>
            body { font-family: 'Inter', sans-serif; background: #f1f5f9; padding: 50px; }
            .container { max-width: 400px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
            h2 { color: #0f172a; margin-bottom: 20px; }
            input, button { width: 100%; padding: 12px; margin: 8px 0; border: 2px solid #e2e8f0; border-radius: 8px; box-sizing: border-box; }
            button { background: #2563eb; color: white; font-weight: 600; border: none; cursor: pointer; }
            button:hover { background: #1d4ed8; }
            .note { color: #ef4444; font-size: 0.9rem; margin-top: 15px; }
        </style>
    </head>
    <body>
        <div class="container">
            <h2>🔐 Reset Admin Password</h2>
            <form method="POST">
                <input type="password" name="secret" placeholder="Secret Key" required>
                <input type="email" name="email" placeholder="Admin Email" required>
                <input type="password" name="new_password" placeholder="New Password (min 8 chars)" required minlength="8">
                <button type="submit">Reset Password</button>
            </form>
            <p class="note">⚠️ Delete this file immediately after use!</p>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// Handle POST request
$secret = $_POST['secret'] ?? '';
$email = $_POST['email'] ?? '';
$new_password = $_POST['new_password'] ?? '';

// Verify secret key
if ($secret !== RESET_SECRET) {
    die('❌ Invalid secret key.');
}

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die('❌ Invalid email format.');
}

// Validate password length
if (strlen($new_password) < 8) {
    die('❌ Password must be at least 8 characters.');
}

// Hash the new password
$password_hash = password_hash($new_password, PASSWORD_DEFAULT);

// Update the admins table
$sql = "UPDATE admins SET password_hash = ? WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('ss', $password_hash, $email);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    echo "✅ Password updated successfully for <strong>" . htmlspecialchars($email) . "</strong>.<br>";
    echo "You can now log in at <a href='admin.php'>admin.php</a>.";
} else {
    echo "❌ No admin found with that email, or no change needed.";
}

$stmt->close();
$conn->close();
?>