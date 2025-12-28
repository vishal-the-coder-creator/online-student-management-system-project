<?php
require_once 'config.php';
requireLogin();

$user = getCurrentUser();

// Redirect to appropriate dashboard based on role
switch ($user['role']) {
    case 'admin':
        header("Location: admin_dashboard.php");
        break;
    case 'teacher':
        header("Location: teacher_dashboard.php");
        break;
    case 'student':
        header("Location: student_dashboard.php");
        break;
    default:
        // If role is not recognized, logout
        logout();
}

exit();
?>