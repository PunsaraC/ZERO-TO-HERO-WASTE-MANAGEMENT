<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get the user's role from the session
$role = $_SESSION['role'];

// Redirect based on role
if ($role == 'USER') {
    header("Location: dashboards/user_dashboard.php");
} elseif ($role == 'WASTE_COLLECTOR') {
    header("Location: dashboards/collector_dashboard.php");
} elseif ($role == 'MUNICIPAL_AUTHORITY') {
    header("Location: dashboards/authority_dashboard.php");
} else {
    // If role is not set or invalid, log them out
    header("Location: logout.php");
}
exit();
?>