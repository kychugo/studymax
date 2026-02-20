<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

requireLogin();

$role = $_SESSION['role'];

if ($role === 'admin') {
    header('Location: admin/dashboard.php');
} elseif ($role === 'teacher') {
    header('Location: teacher/dashboard.php');
} else {
    // Both 'student' and 'public' go to the main student dashboard
    // But we might want to handle them slightly differently later
    header('Location: student_dashboard.php');
}
exit();
?>
