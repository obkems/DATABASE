<?php
// includes/admin-get-reports.php
require_once 'db_config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$status = isset($_GET['status']) && $_GET['status'] !== 'all' ? $_GET['status'] : null;
$indicator = isset($_GET['indicator']) && $_GET['indicator'] !== 'all' ? $_GET['indicator'] : null;

$sql = "SELECT r.*, u.email as user_email 
        FROM reports r 
        LEFT JOIN users u ON r.user_id = u.id 
        WHERE 1=1";

if ($status) {
    $sql .= " AND r.status = '" . $conn->real_escape_string($status) . "'";
}

if ($indicator) {
    $sql .= " AND r.indicator = '" . $conn->real_escape_string($indicator) . "'";
}

$sql .= " ORDER BY r.created_at DESC";

$result = $conn->query($sql);

$reports = [];
while ($row = $result->fetch_assoc()) {
    // Get images
    $img_sql = "SELECT image_path FROM report_images WHERE report_id = ?";
    $img_stmt = $conn->prepare($img_sql);
    $img_stmt->bind_param('i', $row['id']);
    $img_stmt->execute();
    $img_result = $img_stmt->get_result();
    
    $images = [];
    while ($img = $img_result->fetch_assoc()) {
        $images[] = $img['image_path'];
    }
    $img_stmt->close();
    
    $row['images'] = $images;
    $reports[] = $row;
}

echo json_encode(['success' => true, 'reports' => $reports]);
?>