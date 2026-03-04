<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

// Handle assignment submission download
if (isset($_GET['file']) && isset($_GET['student']) && isset($_GET['assign'])) {
    $student_id = (int)$_GET['student'];
    $assignment_id = (int)$_GET['assign'];
    
    global $conn;
    
    $sql = "SELECT file_path, file_name FROM student_assignments WHERE assignment_id = $assignment_id AND student_id = $student_id";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $submission = $result->fetch_assoc();
        $file_path = $submission['file_path'];
        $file_name = $submission['file_name'];
        
        if (file_exists($file_path)) {
            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="' . basename($file_name) . '"');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            header('Content-Length: ' . filesize($file_path));
            
            readfile($file_path);
            exit;
        }
    }
}

header('Location: /LMS/admin/submissions.php');
exit;
?>
