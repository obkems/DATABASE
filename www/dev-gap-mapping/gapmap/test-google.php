<?php
// Simple test for google-auth
require_once 'includes/db_config.php';
echo "db_config loaded OK<br>";

$test = $conn->query("SELECT 1");
if ($test) {
    echo "Database connected OK<br>";
} else {
    echo "Database error: " . $conn->error;
}
?>