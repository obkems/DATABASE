<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Testing Database Connection</h2>";

$db_path = __DIR__ . '/includes/db_config.php';
echo "Looking for db_config.php at: " . $db_path . "<br>";

if (file_exists($db_path)) {
    echo "✅ db_config.php found!<br>";
    require_once $db_path;
    echo "✅ Database connected successfully!<br>";
    
    // Test query
    $result = $conn->query("SELECT 1");
    if ($result) {
        echo "✅ Query executed successfully!<br>";
    } else {
        echo "❌ Query failed: " . $conn->error . "<br>";
    }
} else {
    echo "❌ db_config.php NOT found!<br>";
}
?>