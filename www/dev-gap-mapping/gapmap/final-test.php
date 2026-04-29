<?php
require_once 'includes/db_config.php';

echo "<h2>✅ CONNECTION TEST</h2>";
echo "<p>PHP Version: " . phpversion() . "</p>";
echo "<p style='color:green'>✓ Database connected successfully!</p>";
echo "<p>MySQL charset: " . $conn->character_set_name() . "</p>";

// Test query
$result = $conn->query("SELECT 1");
if ($result) {
    echo "<p style='color:green'>✓ Query works!</p>";
}

// Check tables
$tables = $conn->query("SHOW TABLES");
if ($tables) {
    echo "<p>Tables in database:</p><ul>";
    while ($table = $tables->fetch_array()) {
        echo "<li>" . $table[0] . "</li>";
    }
    echo "</ul>";
}
?>