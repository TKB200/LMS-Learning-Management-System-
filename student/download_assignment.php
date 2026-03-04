<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

requireStudent();

// Handle assignment download
if (isset($_GET['assignment_id']) && is_numeric($_GET['assignment_id'])) {
    $assignment_id = (int)$_GET['assignment_id'];
    $student_id = $_SESSION['user_id'];
    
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

header('Location: /LMS/student/assignments.php');
exit;
?>
