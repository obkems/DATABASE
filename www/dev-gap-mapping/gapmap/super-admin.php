<?php
// super-admin.php - COMPLETE ADMIN MANAGEMENT
require_once 'includes/db_config.php';

// Super secret key (CHANGE THIS TO SOMETHING ONLY YOU KNOW!)
define('SECRET_KEY', '1234');

// Check authentication
$isSuperAdmin = isset($_SESSION['admin_id']) && $_SESSION['admin_role'] === 'super_admin';

if (!$isSuperAdmin) {
    // If not logged in as super admin, require secret key
    if (!isset($_POST['secret']) || $_POST['secret'] !== SECRET_KEY) {
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <title>Super Admin Access</title>
            <style>
                body { font-family: 'Inter', sans-serif; background: #f1f5f9; padding: 50px; }
                .container { max-width: 400px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
                h2 { color: #0f172a; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
                input { width: 100%; padding: 12px; margin: 10px 0; border: 2px solid #e2e8f0; border-radius: 8px; }
                button { background: #2563eb; color: white; padding: 12px 20px; border: none; border-radius: 8px; cursor: pointer; width: 100%; font-weight: 600; }
                button:hover { background: #1d4ed8; }
                .note { margin-top: 20px; color: #64748b; font-size: 0.9rem; }
            </style>
        </head>
        <body>
            <div class="container">
                <h2>
                    <i class="fas fa-crown" style="color: #f59e0b;"></i>
                    Super Admin Access
                </h2>
                <form method="POST">
                    <input type="password" name="secret" placeholder="Enter Secret Key" required>
                    <button type="submit">Access Control Panel</button>
                </form>
                <div class="note">
                    <i class="fas fa-shield-alt"></i> This page is restricted. Contact system administrator for access.
                </div>
            </div>
        </body>
        </html>
        <?php
        exit;
    }
}

// Handle admin creation
if (isset($_POST['create_admin'])) {
    $email = $conn->real_escape_string($_POST['email']);
    $full_name = $conn->real_escape_string($_POST['full_name']);
    $password = $_POST['password'];
    $role = $conn->real_escape_string($_POST['role']);
    
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    
    // Check if user exists in users table
    $user_id = null;
    $user_check = $conn->query("SELECT id FROM users WHERE email = '$email'");
    if ($user_check->num_rows > 0) {
        $user = $user_check->fetch_assoc();
        $user_id = $user['id'];
        $conn->query("UPDATE users SET is_admin = TRUE WHERE id = $user_id");
    }
    
    $sql = "INSERT INTO admins (user_id, email, password_hash, full_name, role) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('issss', $user_id, $email, $password_hash, $full_name, $role);
    
    if ($stmt->execute()) {
        $success = "✅ Admin created successfully!";
    } else {
        $error = "❌ Error: " . $conn->error;
    }
    $stmt->close();
}

// Handle admin deletion
if (isset($_POST['delete_admin'])) {
    $admin_id = intval($_POST['admin_id']);
    
    // Prevent deleting yourself
    if (isset($_SESSION['admin_id']) && $admin_id == $_SESSION['admin_id']) {
        $error = "❌ You cannot delete yourself!";
    } else {
        $sql = "DELETE FROM admins WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('i', $admin_id);
        
        if ($stmt->execute()) {
            $success = "✅ Admin removed successfully!";
        } else {
            $error = "❌ Error: " . $conn->error;
        }
        $stmt->close();
    }
}

// Handle role update
if (isset($_POST['update_role'])) {
    $admin_id = intval($_POST['admin_id']);
    $new_role = $conn->real_escape_string($_POST['new_role']);
    
    $sql = "UPDATE admins SET role = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('si', $new_role, $admin_id);
    
    if ($stmt->execute()) {
        $success = "✅ Role updated successfully!";
    } else {
        $error = "❌ Error: " . $conn->error;
    }
    $stmt->close();
}

// Get all admins
$admins = $conn->query("SELECT a.*, u.email as user_email FROM admins a LEFT JOIN users u ON a.user_id = u.id ORDER BY 
    CASE a.role 
        WHEN 'super_admin' THEN 1 
        WHEN 'admin' THEN 2 
        WHEN 'moderator' THEN 3 
    END, a.created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin Control Panel | DevGapMap</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: #f1f5f9;
            padding: 30px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .header {
            background: white;
            padding: 20px 30px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        h1 {
            font-size: 2rem;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .back-link {
            color: #2563eb;
            text-decoration: none;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .back-link:hover {
            text-decoration: underline;
        }
        
        .grid {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 30px;
        }
        
        .card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        
        .card h2 {
            margin-bottom: 20px;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.3rem;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 10px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #334155;
            font-size: 0.9rem;
        }
        
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s;
        }
        
        .form-group input:focus,
        .form-group select:focus {
            border-color: #2563eb;
            outline: none;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
        }
        
        button {
            background: #2563eb;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s;
            font-size: 1rem;
        }
        
        button:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(37,99,235,0.3);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th {
            text-align: left;
            padding: 12px;
            background: #f8fafc;
            color: #0f172a;
            font-weight: 600;
            font-size: 0.9rem;
            border-bottom: 2px solid #e2e8f0;
        }
        
        td {
            padding: 12px;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .role-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-block;
        }
        
        .role-super_admin {
            background: #fee2e2;
            color: #dc2626;
        }
        
        .role-admin {
            background: #dbeafe;
            color: #2563eb;
        }
        
        .role-moderator {
            background: #f3e8ff;
            color: #9333ea;
        }
        
        .action-form {
            display: inline-block;
            margin-right: 5px;
        }
        
        .action-btn {
            padding: 6px 12px;
            font-size: 0.85rem;
            width: auto;
            margin: 2px;
        }
        
        .delete-btn {
            background: #ef4444;
        }
        
        .delete-btn:hover {
            background: #dc2626;
        }
        
        .role-select {
            padding: 4px;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            font-size: 0.85rem;
        }
        
        .message {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .success {
            background: #d4edda;
            color: #059669;
            border: 1px solid #a7f3d0;
        }
        
        .error {
            background: #f8d7da;
            color: #dc2626;
            border: 1px solid #fecaca;
        }
        
        .secret-note {
            margin-top: 20px;
            padding: 15px;
            background: #fff3cd;
            color: #d97706;
            border-radius: 8px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .current-admin {
            background: #f0fdf4;
            color: #059669;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 0.8rem;
            margin-left: 5px;
        }
        
        @media (max-width: 768px) {
            .grid {
                grid-template-columns: 1fr;
            }
            
            body {
                padding: 15px;
            }
            
            .header {
                flex-direction: column;
                gap: 10px;
                text-align: center;
            }
            
            table {
                display: block;
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>
                <i class="fas fa-crown" style="color: #f59e0b;"></i>
                Super Admin Control Panel
            </h1>
            <a href="admin.php" class="back-link">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
        
        <?php if (isset($success)): ?>
            <div class="message success">
                <i class="fas fa-check-circle"></i>
                <?php echo $success; ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="message error">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <div class="grid">
            <!-- Create New Admin Form -->
            <div class="card">
                <h2>
                    <i class="fas fa-user-plus" style="color: #2563eb;"></i>
                    Create New Admin
                </h2>
                
                <form method="POST">
                    <div class="form-group">
                        <label>Full Name:</label>
                        <input type="text" name="full_name" required placeholder="John Doe">
                    </div>
                    
                    <div class="form-group">
                        <label>Email:</label>
                        <input type="email" name="email" required placeholder="admin@example.com">
                    </div>
                    
                    <div class="form-group">
                        <label>Password:</label>
                        <input type="password" name="password" required minlength="8" placeholder="Min 8 characters">
                    </div>
                    
                    <div class="form-group">
                        <label>Role:</label>
                        <select name="role">
                            <option value="moderator">Moderator</option>
                            <option value="admin">Admin</option>
                            <option value="super_admin">Super Admin</option>
                        </select>
                    </div>
                    
                    <button type="submit" name="create_admin">
                        <i class="fas fa-plus-circle"></i> Create Admin
                    </button>
                </form>
                
                <div class="secret-note">
                    <i class="fas fa-shield-alt"></i>
                    <strong>Security Note:</strong> Keep this page URL secret! Only super admins should have access.
                </div>
            </div>
            
            <!-- Admin List -->
            <div class="card">
                <h2>
                    <i class="fas fa-users-cog" style="color: #2563eb;"></i>
                    Manage Admins (<?php echo $admins->num_rows; ?> total)
                </h2>
                
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($admin = $admins->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <?php echo htmlspecialchars($admin['full_name']); ?>
                                <?php if (isset($_SESSION['admin_id']) && $admin['id'] == $_SESSION['admin_id']): ?>
                                    <span class="current-admin">(You)</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($admin['email']); ?></td>
                            <td>
                                <span class="role-badge role-<?php echo $admin['role']; ?>">
                                    <?php echo ucfirst($admin['role']); ?>
                                </span>
                            </td>
                            <td>
                                <?php if (!isset($_SESSION['admin_id']) || $admin['id'] != $_SESSION['admin_id']): ?>
                                    <!-- Delete Form -->
                                    <form method="POST" class="action-form" onsubmit="return confirm('⚠️ Are you sure you want to remove this admin? This action cannot be undone.');">
                                        <input type="hidden" name="admin_id" value="<?php echo $admin['id']; ?>">
                                        <button type="submit" name="delete_admin" class="action-btn delete-btn">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                    
                                    <!-- Role Update Form -->
                                    <form method="POST" class="action-form">
                                        <input type="hidden" name="admin_id" value="<?php echo $admin['id']; ?>">
                                        <select name="new_role" class="role-select" onchange="this.form.submit()">
                                            <option value="moderator" <?php echo $admin['role'] == 'moderator' ? 'selected' : ''; ?>>Moderator</option>
                                            <option value="admin" <?php echo $admin['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                                            <option value="super_admin" <?php echo $admin['role'] == 'super_admin' ? 'selected' : ''; ?>>Super Admin</option>
                                        </select>
                                        <input type="hidden" name="update_role" value="1">
                                    </form>
                                <?php else: ?>
                                    <span style="color: #94a3b8; font-size: 0.9rem;">Current session</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>