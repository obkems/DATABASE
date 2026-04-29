<?php
// includes/check-session.php
// THIS FILE CHECKS IF A USER IS ALREADY LOGGED IN

require_once 'db_config.php';

header('Content-Type: application/json');

// Check if session has user_id (meaning they're logged in)
if (isset($_SESSION['user_id'])) {
    // User is logged in - send their info back
    echo json_encode([
        'logged_in' => true,
        'user' => [
            'id' => $_SESSION['user_id'],
            'email' => $_SESSION['user_email']
        ]
    ]);
} else {
    // No user logged in
    echo json_encode(['logged_in' => false]);
}
?>