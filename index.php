<?php
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/functions.php';

if (isLoggedIn()) {
    if (isAdmin()) {
        redirectTo('/LMS/admin/dashboard.php');
    } else {
        redirectTo('/LMS/student/dashboard.php');
    }
} else {
    redirectTo('/LMS/login.php');
}
?>
