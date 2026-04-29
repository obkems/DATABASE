<?php
// includes/get-communities.php
require_once 'db_config.php';

header('Content-Type: application/json');

// Count unique locations from reports
$result = $conn->query("SELECT COUNT(DISTINCT location_text) as count FROM reports WHERE location_text IS NOT NULL AND location_text != ''");
$count = $result->fetch_assoc()['count'];

// If no locations yet, return default
if ($count == 0) {
    $count = 15; // Default mock value
}

echo json_encode(['success' => true, 'count' => $count]);
?>