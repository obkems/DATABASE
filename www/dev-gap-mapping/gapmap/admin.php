<?php
// admin.php - Main Admin Dashboard with First-Time Setup
session_start();

require_once 'includes/db_config.php';

// Check if there are any admins in the database
$admin_count_result = $conn->query("SELECT COUNT(*) as count FROM admins");
$admin_count = $admin_count_result->fetch_assoc()['count'];
$first_time = ($admin_count == 0); // true if no admins exist

// Handle first-time setup form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['first_time_setup'])) {
    header('Content-Type: application/json');
    $full_name = $conn->real_escape_string($_POST['full_name']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];
    $role = 'super_admin'; // first admin is always super admin

    // Validate
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Invalid email']);
        exit;
    }
    if (strlen($password) < 8) {
        echo json_encode(['success' => false, 'message' => 'Password must be at least 8 characters']);
        exit;
    }

    // Check if email already used in admins (should not happen, but just in case)
    $check = $conn->query("SELECT id FROM admins WHERE email = '$email'");
    if ($check->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'Email already registered as admin']);
        exit;
    }

    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Insert into users table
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
        echo json_encode(['success' => true, 'message' => 'Super admin created successfully. You can now log in.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to create admin: ' . $conn->error]);
    }
    $stmt->close();
    exit;
}

// Check if admin is logged in
$isLoggedIn = isset($_SESSION['admin_id']);
$adminName = $_SESSION['admin_name'] ?? '';
$adminRole = $_SESSION['admin_role'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Dashboard | DevGapMap</title>
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
  <!-- Font Awesome -->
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
      color: #0f172a;
      line-height: 1.5;
      padding: 1.5rem;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }
    .nav-container {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1.5rem;
      flex-wrap: wrap;
      gap: 1rem;
      background: white;
      padding: 1rem 1.5rem;
      border-radius: 12px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.03);
    }
    h1 {
      font-size: 1.6rem;
      font-weight: 700;
      background: linear-gradient(135deg, #0f172a, #334155);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      letter-spacing: -0.02em;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
    .nav-links {
      display: flex;
      gap: 0.75rem;
      flex-wrap: wrap;
      align-items: center;
    }
    .nav-links a {
      text-decoration: none;
      color: #0f172a;
      font-weight: 500;
      font-size: 0.9rem;
      padding: 0.4rem 1rem;
      border-radius: 8px;
      transition: all 0.2s ease;
      background: #f8fafc;
      border: 1px solid #e2e8f0;
    }
    .nav-links a:hover {
      background: #2563eb;
      color: white;
      border-color: #2563eb;
    }
    .logout-btn {
      background: #ef4444 !important;
      color: white !important;
      border-color: #ef4444 !important;
    }
    .logout-btn:hover {
      background: #dc2626 !important;
    }
    .admin-info {
      background: #e8f0fe;
      padding: 0.4rem 1rem;
      border-radius: 20px;
      color: #2563eb;
      font-weight: 600;
      font-size: 0.9rem;
      border: 1px solid #2563eb20;
    }
    .super-admin-link {
      background: #f59e0b !important;
      color: white !important;
      border-color: #f59e0b !important;
    }
    .super-admin-link:hover {
      background: #d97706 !important;
    }
    .auth-section {
      background: white;
      padding: 2rem;
      border-radius: 16px;
      box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1);
      max-width: 450px;
      margin: 2rem auto;
      border: 1px solid #e2e8f0;
      width: 100%;
    }
    .auth-section h2 {
      font-size: 1.5rem;
      margin-bottom: 1.5rem;
      text-align: center;
    }
    .auth-section div {
      display: flex;
      flex-direction: column;
      gap: 1rem;
    }
    input, select {
      padding: 0.875rem 1rem;
      border: 2px solid #e2e8f0;
      border-radius: 10px;
      font-size: 0.95rem;
      font-family: 'Inter', sans-serif;
      transition: all 0.2s ease;
      background: white;
      width: 100%;
    }
    input:focus, select:focus {
      outline: none;
      border-color: #2563eb;
      box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
    }
    .btn {
      padding: 0.875rem 1.5rem;
      border: none;
      border-radius: 10px;
      font-weight: 600;
      font-size: 0.95rem;
      cursor: pointer;
      transition: all 0.2s ease;
      font-family: 'Inter', sans-serif;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
    }
    .btn-primary {
      background: linear-gradient(135deg, #2563eb, #1d4ed8);
      color: white;
    }
    .btn-primary:hover {
      transform: translateY(-1px);
      box-shadow: 0 4px 12px rgba(37,99,235,0.3);
    }
    .btn-outline {
      background: transparent;
      border: 2px solid #2563eb;
      color: #2563eb;
      padding: 0.5rem 1rem;
      font-size: 0.85rem;
    }
    .btn-outline:hover {
      background: #2563eb;
      color: white;
    }
    .btn-danger {
      background: #ef4444;
      color: white;
    }
    .btn-danger:hover {
      background: #dc2626;
    }
    .auth-status {
      margin-top: 1rem;
      color: #dc2626;
      font-weight: 500;
      text-align: center;
      font-size: 0.9rem;
    }
    #dashboardSection {
      background: white;
      border-radius: 16px;
      padding: 1.5rem;
      box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1);
      border: 1px solid #e2e8f0;
      width: 100%;
    }
    .stats-container {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 1rem;
      margin-bottom: 2rem;
    }
    .stat-card {
      background: #f8fafc;
      padding: 1.25rem 0.75rem;
      border-radius: 12px;
      border: 1px solid #e2e8f0;
      text-align: center;
    }
    .stat-card i {
      font-size: 1.5rem;
      color: #2563eb;
      margin-bottom: 0.5rem;
    }
    .stat-number {
      font-size: 1.75rem;
      font-weight: 700;
      color: #0f172a;
      line-height: 1.2;
    }
    .stat-label {
      color: #64748b;
      font-weight: 500;
      font-size: 0.85rem;
    }
    .filter-controls {
      display: flex;
      gap: 0.75rem;
      flex-wrap: wrap;
      margin-bottom: 1.5rem;
    }
    .filter-controls select {
      width: auto;
      min-width: 140px;
      padding: 0.6rem 2rem 0.6rem 0.75rem;
      font-size: 0.9rem;
      background: white;
      cursor: pointer;
    }
    .table-responsive {
      overflow-x: auto;
      margin-bottom: 1.5rem;
      border-radius: 12px;
      border: 1px solid #e2e8f0;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      font-size: 0.9rem;
      min-width: 1000px;
    }
    th {
      background: #f8fafc;
      color: #0f172a;
      font-weight: 600;
      font-size: 0.8rem;
      text-transform: uppercase;
      letter-spacing: 0.3px;
      padding: 0.875rem 1rem;
      border-bottom: 2px solid #e2e8f0;
      white-space: nowrap;
    }
    td {
      padding: 0.875rem 1rem;
      border-bottom: 1px solid #e2e8f0;
      color: #334155;
      white-space: nowrap;
    }
    tr:last-child td {
      border-bottom: none;
    }
    tr:hover td {
      background: #f8fafc;
    }
    .status-badge {
      padding: 0.35rem 0.75rem;
      border-radius: 20px;
      display: inline-block;
      font-weight: 600;
      font-size: 0.8rem;
      white-space: nowrap;
    }
    .status-verified {
      background: #d4edda;
      color: #059669;
    }
    .status-pending {
      background: #fff3cd;
      color: #d97706;
    }
    .status-rejected {
      background: #f8d7da;
      color: #dc2626;
    }
    .add-point-section {
      background: #f8fafc;
      padding: 1.5rem;
      border-radius: 12px;
      margin: 1.5rem 0;
      border: 1px dashed #2563eb;
    }
    .add-point-section h3 {
      margin-top: 0;
      margin-bottom: 1rem;
      color: #0f172a;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      font-size: 1.1rem;
    }
    .form-row {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 0.75rem;
    }
    .form-row select,
    .form-row input {
      flex: 1;
      min-width: 150px;
      padding: 0.75rem;
      font-size: 0.9rem;
    }
    .form-row .btn {
      padding: 0.75rem 1.5rem;
      white-space: nowrap;
    }
    #passwordSection {
      background: #f8fafc;
      padding: 1.5rem;
      border-radius: 12px;
      margin: 1.5rem 0;
      border: 1px solid #e2e8f0;
    }
    #passwordSection h3 {
      margin-top: 0;
      margin-bottom: 1rem;
      font-size: 1.1rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
    .password-form {
      display: flex;
      flex-direction: column;
      gap: 0.75rem;
      max-width: 400px;
    }
    .password-form input {
      padding: 0.75rem;
    }
    .password-form .btn {
      width: auto;
      padding: 0.75rem 1.5rem;
    }
    .footer-note {
      margin-top: 1.5rem;
      text-align: center;
      color: #64748b;
      font-weight: 500;
      font-size: 0.85rem;
      padding: 1rem;
      border-top: 1px solid #e2e8f0;
    }
    h2 {
      font-size: 1.4rem;
      margin-bottom: 1.25rem;
      padding-bottom: 0.5rem;
      border-bottom: 2px solid #2563eb;
      display: inline-block;
    }
    @media (max-width: 1200px) {
      .stats-container { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 768px) {
      body { padding: 1rem; }
      .nav-container { flex-direction: column; align-items: flex-start; }
      .nav-links { width: 100%; justify-content: flex-start; }
      h1 { font-size: 1.4rem; }
      .stats-container { grid-template-columns: repeat(2, 1fr); gap: 0.75rem; }
      .stat-card { padding: 1rem 0.5rem; }
      .stat-number { font-size: 1.4rem; }
      .filter-controls { flex-direction: column; }
      .filter-controls select { width: 100%; }
      .form-row { flex-direction: column; align-items: stretch; }
      .form-row select, .form-row input { width: 100%; }
      .password-form .btn { width: 100%; }
    }
    @media (max-width: 480px) {
      .stats-container { grid-template-columns: 1fr; }
      .nav-links { flex-direction: column; gap: 0.5rem; }
      .nav-links a { width: 100%; text-align: center; }
    }
    @keyframes slideIn {
      from { opacity: 0; transform: translateY(15px); }
      to { opacity: 1; transform: translateY(0); }
    }
    #dashboardSection { animation: slideIn 0.4s ease; }
    .action-buttons { display: flex; gap: 0.4rem; flex-wrap: wrap; }
    .action-buttons .btn { padding: 0.4rem 0.75rem; font-size: 0.8rem; }
    .image-indicator { color: #2563eb; display: inline-flex; align-items: center; gap: 0.3rem; }
    .setup-note {
      background: #fef3c7;
      border-left: 4px solid #f59e0b;
      padding: 1rem;
      margin-bottom: 1.5rem;
      border-radius: 8px;
      color: #92400e;
    }
  </style>
</head>
<body>

<div class="nav-container">
  <h1><i class="fas fa-shield-alt" style="color: #2563eb;"></i>Admin Dashboard</h1>
  <div class="nav-links">
    <a href="reports.php"><i class="fas fa-edit"></i> Submit Report</a>
    <a href="map.html"><i class="fas fa-map"></i> View Map</a>
    <?php if ($isLoggedIn && $adminRole === 'super_admin'): ?>
      <a href="super-admin.php" class="super-admin-link"><i class="fas fa-crown"></i> Super Admin</a>
    <?php endif; ?>
    <?php if ($isLoggedIn): ?>
      <span class="admin-info"><i class="fas fa-user-cog"></i> <?php echo htmlspecialchars($adminName); ?> (<?php echo $adminRole; ?>)</span>
      <a href="includes/admin-logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
    <?php endif; ?>
  </div>
</div>

<!-- LOGIN / SETUP SECTION -->
<section id="loginSection" class="auth-section" style="<?php echo $isLoggedIn ? 'display:none;' : ''; ?>">
  <div>
    <?php if ($first_time): ?>
      <div class="setup-note">
        <i class="fas fa-info-circle"></i> No admin accounts found. Please create the first super admin account.
      </div>
      <h2><i class="fas fa-crown" style="color: #f59e0b;"></i> First-Time Setup</h2>
      <div style="position: relative;">
        <i class="fas fa-user" style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: #94a3b8;"></i>
        <input type="text" id="setupName" placeholder="Full Name" style="padding-left: 2.8rem;" />
      </div>
      <div style="position: relative;">
        <i class="fas fa-envelope" style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: #94a3b8;"></i>
        <input type="email" id="setupEmail" placeholder="Email" style="padding-left: 2.8rem;" />
      </div>
      <div style="position: relative;">
        <i class="fas fa-lock" style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: #94a3b8;"></i>
        <input type="password" id="setupPassword" placeholder="Password (min 8 chars)" style="padding-left: 2.8rem;" />
      </div>
      <button class="btn btn-primary" id="setupBtn">
        <i class="fas fa-user-plus"></i> Create Super Admin
      </button>
      <p id="setupStatus" class="auth-status"></p>
    <?php else: ?>
      <h2>Admin Login</h2>
      <div style="position: relative;">
        <i class="fas fa-envelope" style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: #94a3b8;"></i>
        <input type="email" id="adminEmail" placeholder="Admin Email" style="padding-left: 2.8rem;" />
      </div>
      <div style="position: relative;">
        <i class="fas fa-lock" style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: #94a3b8;"></i>
        <input type="password" id="adminPassword" placeholder="Password" style="padding-left: 2.8rem;" />
      </div>
      <button class="btn btn-primary" id="loginBtn">
        <i class="fas fa-sign-in-alt"></i> Login
      </button>
      <p id="loginStatus" class="auth-status"></p>
    <?php endif; ?>
  </div>
</section>

<!-- DASHBOARD SECTION -->
<section id="dashboardSection" style="<?php echo $isLoggedIn ? '' : 'display:none;'; ?>">
  <!-- Stats Cards -->
  <div class="stats-container">
    <div class="stat-card">
      <i class="fas fa-clock"></i>
      <div class="stat-number" id="pendingCount">0</div>
      <div class="stat-label">Pending</div>
    </div>
    <div class="stat-card">
      <i class="fas fa-check-circle"></i>
      <div class="stat-number" id="verifiedCount">0</div>
      <div class="stat-label">Verified</div>
    </div>
    <div class="stat-card">
      <i class="fas fa-times-circle"></i>
      <div class="stat-number" id="rejectedCount">0</div>
      <div class="stat-label">Rejected</div>
    </div>
    <div class="stat-card">
      <i class="fas fa-users"></i>
      <div class="stat-number" id="userCount">0</div>
      <div class="stat-label">Users</div>
    </div>
  </div>

  <h2><i class="fas fa-chart-bar" style="color: #2563eb;"></i> Live Reports</h2>
  
  <!-- Filter Controls -->
  <div class="filter-controls">
    <select id="statusFilter">
      <option value="all">All Reports</option>
      <option value="pending">Pending Only</option>
      <option value="verified">Verified Only</option>
      <option value="rejected">Rejected Only</option>
    </select>
    
    <select id="indicatorFilter">
      <option value="all">All Indicators</option>
      <option value="Healthcare">Healthcare</option>
      <option value="Education">Education</option>
      <option value="Road Infrastructure">Road Infrastructure</option>
      <option value="Water & Sanitation">Water & Sanitation</option>
      <option value="Electricity">Electricity</option>
    </select>
    
    <button class="btn btn-outline" id="refreshBtn">
      <i class="fas fa-sync-alt"></i> Refresh
    </button>
  </div>

  <!-- Table -->
  <div class="table-responsive">
    <table id="reportsTable">
      <thead>
        <tr>
          <th>Indicator</th>
          <th>Description</th>
          <th>Location</th>
          <th>User</th>
          <th>Time</th>
          <th>Status</th>
          <th>Image</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody id="reportsTableBody">
        <tr>
          <td colspan="8" style="text-align: center;">Loading reports...</td>
        </tr>
      </tbody>
    </table>
  </div>

  <!-- Add New Report -->
  <div class="add-point-section">
    <h3><i class="fas fa-map-marker-alt" style="color: #2563eb;"></i> Add New Report</h3>
    <div class="form-row">
      <select id="category">
        <option value="Healthcare">Healthcare</option>
        <option value="Education">Education</option>
        <option value="Road Infrastructure">Road Infrastructure</option>
        <option value="Water & Sanitation">Water & Sanitation</option>
        <option value="Electricity">Electricity</option>
      </select>
      <input id="locationInput" placeholder="Location (e.g., Ada East)" />
      <input id="description" placeholder="Description" />
      <button class="btn btn-primary" id="savePointBtn">
        <i class="fas fa-save"></i> Save
      </button>
    </div>
  </div>

  <!-- Password Change -->
  <div id="passwordSection">
    <h3><i class="fas fa-key" style="color: #2563eb;"></i> Change Password</h3>
    <div class="password-form">
      <input type="password" id="currentPassword" placeholder="Current Password" />
      <input type="password" id="newPassword" placeholder="New Password (min 8 chars)" />
      <input type="password" id="confirmNewPassword" placeholder="Confirm New Password" />
      <button class="btn btn-outline" id="changePasswordBtn">
        <i class="fas fa-save"></i> Update Password
      </button>
      <p id="passwordStatus" class="auth-status"></p>
    </div>
  </div>
  
  <div class="footer-note">
    <i class="fas fa-info-circle" style="color: #2563eb;"></i>
    Admin access only. All actions are logged.
  </div>
</section>

<script>
// Get elements
const loginSection = document.getElementById('loginSection');
const dashboardSection = document.getElementById('dashboardSection');
const loginBtn = document.getElementById('loginBtn');
const loginStatus = document.getElementById('loginStatus');
const reportsTableBody = document.getElementById('reportsTableBody');
const refreshBtn = document.getElementById('refreshBtn');
const statusFilter = document.getElementById('statusFilter');
const indicatorFilter = document.getElementById('indicatorFilter');
const savePointBtn = document.getElementById('savePointBtn');

// Stats elements
const pendingCount = document.getElementById('pendingCount');
const verifiedCount = document.getElementById('verifiedCount');
const rejectedCount = document.getElementById('rejectedCount');
const userCount = document.getElementById('userCount');

// Check if already logged in (PHP session)
<?php if ($isLoggedIn): ?>
window.addEventListener('load', function() {
    loadReports();
    loadStats();
});
<?php endif; ?>

// First-time setup handler (if present)
<?php if ($first_time): ?>
const setupBtn = document.getElementById('setupBtn');
const setupStatus = document.getElementById('setupStatus');

setupBtn.addEventListener('click', async function() {
    const name = document.getElementById('setupName').value.trim();
    const email = document.getElementById('setupEmail').value.trim();
    const password = document.getElementById('setupPassword').value.trim();

    if (!name || !email || !password) {
        setupStatus.textContent = 'All fields are required.';
        return;
    }

    if (password.length < 8) {
        setupStatus.textContent = 'Password must be at least 8 characters.';
        return;
    }

    setupBtn.disabled = true;
    setupBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating...';

    try {
        const response = await fetch(window.location.href, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({
                first_time_setup: '1',
                full_name: name,
                email: email,
                password: password
            })
        });

        const data = await response.json();

        if (data.success) {
            setupStatus.innerHTML = '✅ ' + data.message;
            setupStatus.style.color = '#059669';
            // Reload page after short delay to show login form
            setTimeout(() => location.reload(), 2000);
        } else {
            setupStatus.textContent = '❌ ' + data.message;
            setupStatus.style.color = '#dc2626';
            setupBtn.disabled = false;
            setupBtn.innerHTML = '<i class="fas fa-user-plus"></i> Create Super Admin';
        }
    } catch (error) {
        console.error('Error:', error);
        setupStatus.textContent = 'Connection error.';
        setupStatus.style.color = '#dc2626';
        setupBtn.disabled = false;
        setupBtn.innerHTML = '<i class="fas fa-user-plus"></i> Create Super Admin';
    }
});
<?php endif; ?>

// LOGIN HANDLER
loginBtn?.addEventListener('click', async function() {
    const email = document.getElementById('adminEmail').value.trim();
    const password = document.getElementById('adminPassword').value.trim();
    
    if (!email || !password) {
        alert('Please enter both email and password');
        return;
    }
    
    loginBtn.disabled = true;
    loginBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Logging in...';
    
    try {
        const response = await fetch('includes/admin-auth.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ email, password })
        });
        
        const data = await response.json();
        
        if (data.success) {
            loginSection.style.display = 'none';
            dashboardSection.style.display = 'block';
            loginStatus.textContent = '';
            location.reload(); // Refresh to show nav with admin info
        } else {
            loginStatus.textContent = data.message || 'Login failed';
            loginStatus.style.color = '#dc2626';
        }
    } catch (error) {
        console.error('Error:', error);
        loginStatus.textContent = 'Connection error';
        loginStatus.style.color = '#dc2626';
    } finally {
        loginBtn.disabled = false;
        loginBtn.innerHTML = '<i class="fas fa-sign-in-alt"></i> Login';
    }
});

// CHANGE PASSWORD
document.getElementById('changePasswordBtn')?.addEventListener('click', async () => {
    const current = document.getElementById('currentPassword').value;
    const newPass = document.getElementById('newPassword').value;
    const confirm = document.getElementById('confirmNewPassword').value;
    const statusEl = document.getElementById('passwordStatus');
    
    if (!current || !newPass || !confirm) {
        statusEl.textContent = 'All fields are required';
        statusEl.style.color = '#dc2626';
        return;
    }
    
    if (newPass !== confirm) {
        statusEl.textContent = 'New passwords do not match';
        statusEl.style.color = '#dc2626';
        return;
    }
    
    if (newPass.length < 8) {
        statusEl.textContent = 'Password must be at least 8 characters';
        statusEl.style.color = '#dc2626';
        return;
    }
    
    document.getElementById('changePasswordBtn').disabled = true;
    document.getElementById('changePasswordBtn').innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating...';
    
    try {
        const response = await fetch('includes/admin-change-password.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ 
                current_password: current,
                new_password: newPass
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            statusEl.innerHTML = '✅ Password changed successfully!';
            statusEl.style.color = '#059669';
            document.getElementById('currentPassword').value = '';
            document.getElementById('newPassword').value = '';
            document.getElementById('confirmNewPassword').value = '';
        } else {
            statusEl.textContent = 'Error: ' + data.message;
            statusEl.style.color = '#dc2626';
        }
    } catch (error) {
        statusEl.textContent = 'Connection error';
        statusEl.style.color = '#dc2626';
    } finally {
        document.getElementById('changePasswordBtn').disabled = false;
        document.getElementById('changePasswordBtn').innerHTML = '<i class="fas fa-save"></i> Update Password';
    }
});

// LOAD REPORTS
async function loadReports() {
    const status = statusFilter.value;
    const indicator = indicatorFilter.value;
    
    try {
        const response = await fetch(`includes/admin-get-reports.php?status=${status}&indicator=${indicator}`);
        const data = await response.json();
        
        if (data.success) {
            displayReports(data.reports);
        } else {
            reportsTableBody.innerHTML = `<tr><td colspan="8" style="text-align: center; color: red;">${data.message}</td></tr>`;
        }
    } catch (error) {
        console.error('Error:', error);
        reportsTableBody.innerHTML = '<tr><td colspan="8" style="text-align: center; color: red;">Error loading reports</td></tr>';
    }
}

function displayReports(reports) {
    if (!reports || reports.length === 0) {
        reportsTableBody.innerHTML = '<tr><td colspan="8" style="text-align: center;">No reports found</td></tr>';
        return;
    }
    
    let html = '';
    
    reports.forEach(report => {
        const time = report.created_at ? new Date(report.created_at).toLocaleString() : 'Unknown';
        
        let statusClass = '';
        let statusText = report.status || 'pending';
        
        if (statusText === 'verified') {
            statusClass = 'status-verified';
            statusText = 'Verified';
        } else if (statusText === 'rejected') {
            statusClass = 'status-rejected';
            statusText = 'Rejected';
        } else {
            statusClass = 'status-pending';
            statusText = 'Pending';
        }
        
        const imageHtml = report.images && report.images.length > 0 
            ? `<span class="image-indicator"><i class="fas fa-image"></i> ${report.images.length}</span>`
            : 'No';
        
        html += `
            <tr>
                <td>${report.indicator || 'N/A'}</td>
                <td>${(report.description || 'N/A').substring(0, 30)}${report.description?.length > 30 ? '...' : ''}</td>
                <td>${(report.location_text || 'N/A').substring(0, 20)}</td>
                <td>${report.user_email ? report.user_email.split('@')[0] : 'Anonymous'}</td>
                <td>${new Date(report.created_at).toLocaleDateString()}</td>
                <td><span class="status-badge ${statusClass}">${statusText}</span></td>
                <td>${imageHtml}</td>
                <td class="action-buttons">
                    ${report.status !== 'verified' ? 
                        `<button class="btn btn-outline confirm-btn" data-id="${report.id}">
                            <i class="fas fa-check"></i>
                        </button>` : ''}
                    ${report.status !== 'rejected' ? 
                        `<button class="btn btn-danger reject-btn" data-id="${report.id}">
                            <i class="fas fa-times"></i>
                        </button>` : ''}
                </td>
            </tr>
        `;
    });
    
    reportsTableBody.innerHTML = html;
    
    document.querySelectorAll('.confirm-btn').forEach(btn => {
        btn.addEventListener('click', () => updateReportStatus(btn.dataset.id, 'verified'));
    });
    
    document.querySelectorAll('.reject-btn').forEach(btn => {
        btn.addEventListener('click', () => updateReportStatus(btn.dataset.id, 'rejected'));
    });
}

async function updateReportStatus(reportId, status) {
    if (!confirm(`Are you sure you want to ${status} this report?`)) return;
    
    try {
        const response = await fetch('includes/admin-update-report.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ report_id: reportId, status: status })
        });
        
        const data = await response.json();
        
        if (data.success) {
            alert(`Report ${status} successfully!`);
            loadReports();
            loadStats();
        } else {
            alert(data.message || 'Error updating report');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Connection error');
    }
}

async function loadStats() {
    try {
        const response = await fetch('includes/admin-get-stats.php');
        const data = await response.json();
        
        if (data.success) {
            pendingCount.textContent = data.stats.pending || 0;
            verifiedCount.textContent = data.stats.verified || 0;
            rejectedCount.textContent = data.stats.rejected || 0;
            userCount.textContent = data.stats.users || 0;
        }
    } catch (error) {
        console.error('Error loading stats:', error);
    }
}

savePointBtn?.addEventListener('click', async function() {
    const indicator = document.getElementById('category').value;
    const location = document.getElementById('locationInput').value.trim();
    const description = document.getElementById('description').value.trim();
    
    if (!location || !description) {
        alert('Please fill in all fields');
        return;
    }
    
    savePointBtn.disabled = true;
    savePointBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
    
    try {
        const response = await fetch('includes/admin-add-report.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                indicator: indicator,
                location: location,
                description: description
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            alert('Report added successfully!');
            document.getElementById('locationInput').value = '';
            document.getElementById('description').value = '';
            loadReports();
            loadStats();
        } else {
            alert(data.message || 'Error adding report');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Connection error');
    } finally {
        savePointBtn.disabled = false;
        savePointBtn.innerHTML = '<i class="fas fa-save"></i> Save';
    }
});

// Filter change events
statusFilter?.addEventListener('change', loadReports);
indicatorFilter?.addEventListener('change', loadReports);
refreshBtn?.addEventListener('click', loadReports);

// Auto-refresh
setInterval(loadReports, 30000);
setInterval(loadStats, 30000);
</script>

</body>
</html>