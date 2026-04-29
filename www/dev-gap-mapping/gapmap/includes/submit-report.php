<?php
// includes/submit-report.php
// THIS FILE SAVES REPORTS TO THE DATABASE

require_once 'db_config.php';

header('Content-Type: application/json');

// SECURITY CHECK: Is user logged in?
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please log in first']);
    exit;
}

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Get logged-in user's ID
$user_id = $_SESSION['user_id'];

// Get form data and clean it
$indicator = $conn->real_escape_string($_POST['indicator']);
$description = $conn->real_escape_string($_POST['description']);
$location_text = $conn->real_escape_string($_POST['location']);

// Get coordinates if they were provided
$latitude = isset($_POST['latitude']) && !empty($_POST['latitude']) ? floatval($_POST['latitude']) : null;
$longitude = isset($_POST['longitude']) && !empty($_POST['longitude']) ? floatval($_POST['longitude']) : null;

// Validate required fields
if (empty($indicator) || empty($description) || empty($location_text)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit;
}

// START DATABASE TRANSACTION (all or nothing)
$conn->begin_transaction();

try {
    // Insert the report into database
    $sql = "INSERT INTO reports (user_id, indicator, description, location_text, latitude, longitude) 
            VALUES (?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('isssdd', $user_id, $indicator, $description, $location_text, $latitude, $longitude);
    
    if (!$stmt->execute()) {
        throw new Exception('Failed to save report');
    }
    
    // Get the ID of this new report
    $report_id = $stmt->insert_id;
    $stmt->close();
    
    // Handle image upload if provided
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['image'];
        $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        // Only allow certain image types
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (!in_array($file_ext, $allowed_ext)) {
            throw new Exception('Invalid image format. Only JPG, PNG, and GIF are allowed.');
        }
        
        // Check file size (max 5MB)
        if ($file['size'] > 5 * 1024 * 1024) {
            throw new Exception('Image size must be less than 5MB');
        }
        
        // Create unique filename to avoid conflicts
        $new_filename = 'report_' . $report_id . '_' . uniqid() . '.' . $file_ext;
        $upload_path = UPLOAD_DIR . $new_filename;
        
        // Move uploaded file to uploads folder
        if (move_uploaded_file($file['tmp_name'], $upload_path)) {
            // Save image info in database
            $img_sql = "INSERT INTO report_images (report_id, image_path, image_size, mime_type) 
                       VALUES (?, ?, ?, ?)";
            $img_stmt = $conn->prepare($img_sql);
            $img_stmt->bind_param('isis', $report_id, $new_filename, $file['size'], $file['type']);
            $img_stmt->execute();
            $img_stmt->close();
        } else {
            throw new Exception('Failed to upload image');
        }
    }
    
    // If we got here, everything worked - save to database
    $conn->commit();
    
    // Send success message back to browser
    echo json_encode([
        'success' => true,
        'message' => 'Report submitted successfully',
        'report_id' => $report_id
    ]);
    
} catch (Exception $e) {
    // If anything failed, undo everything
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>