<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

// Handle admin material download
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $material_id = (int)$_GET['id'];
    global $conn;
    
    $sql = "SELECT file_path, file_name FROM learning_materials WHERE id = $material_id";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $material = $result->fetch_assoc();
        $file_path = $material['file_path'];
        $file_name = $material['file_name'];
        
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

header('Location: /LMS/admin/materials.php');
exit;
?>
