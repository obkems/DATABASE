<?php
// includes/logout.php
// THIS FILE LOGS USERS OUT

require_once 'db_config.php';

// Destroy the session (log out)
session_destroy();

// Send user back to reports page
header('Location: ../reports.php');
exit;
?>