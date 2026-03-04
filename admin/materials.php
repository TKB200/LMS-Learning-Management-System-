<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$materials = getAllMaterials();
$success = '';
$error = '';

// Handle material upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'upload') {
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    
    if (!empty($title) && isset($_FILES['material_file']) && $_FILES['material_file']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['material_file'];
        $file_name = basename($file['name']);
        $file_ext = pathinfo($file_name, PATHINFO_EXTENSION);
        
        // Generate unique filename
        $new_file_name = 'material_' . time() . '_' . uniqid() . '.' . $file_ext;
        $file_path = '../uploads/materials/' . $new_file_name;
        
        // Validate file size (max 100 MB)
        if ($file['size'] > 104857600) {
            $error = 'File size exceeds maximum limit of 100 MB';
        } else {
            if (move_uploaded_file($file['tmp_name'], $file_path)) {
                if (uploadMaterial($title, $description, $file_path, $file_name, $_SESSION['user_id'])) {
                    $success = 'Material uploaded successfully!';
                    header('Refresh: 1');
                } else {
                    unlink($file_path);
                    $error = 'Failed to save material to database';
                }
            } else {
                $error = 'Failed to upload file';
            }
        }
    } else {
        $error = 'Title and file are required';
    }
}

// Handle material deletion
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $material_id = (int)$_GET['delete'];
    if (deleteMaterial($material_id)) {
        $success = 'Material deleted successfully!';
        header('Refresh: 1');
    } else {
        $error = 'Failed to delete material';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Learning Materials</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <nav class="navbar">
            <div class="navbar-brand">LMS - Admin Panel</div>
            <ul class="navbar-menu">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="users.php">Users</a></li>
                <li><a href="assignments.php">Assignments</a></li>
                <li><a href="materials.php" class="active">Learning Materials</a></li>
                <li><a href="../logout.php">Logout (<?php echo htmlspecialchars($_SESSION['full_name']); ?>)</a></li>
            </ul>
        </nav>
        
        <main class="main-content">
            <h1>Learning Materials Management</h1>
            
            <?php if (!empty($success)): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <?php if (!empty($error)): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <div class="section">
                <h2>Upload New Material</h2>
                <form method="POST" action="" enctype="multipart/form-data" class="form-create">
                    <input type="hidden" name="action" value="upload">
                    
                    <div class="form-group">
                        <label for="title">Material Title:</label>
                        <input type="text" id="title" name="title" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description:</label>
                        <textarea id="description" name="description" rows="4"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="material_file">Select File (Max 100 MB):</label>
                        <input type="file" id="material_file" name="material_file" required>
                    </div>
                    
                    <button type="submit" class="btn btn-success">Upload Material</button>
                </form>
            </div>
            
            <div class="section">
                <h2>Materials List</h2>
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>File Name</th>
                            <th>Upload Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($materials)): ?>
                            <?php foreach ($materials as $material): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($material['id']); ?></td>
                                    <td><?php echo htmlspecialchars($material['title']); ?></td>
                                    <td><?php echo htmlspecialchars(substr($material['description'], 0, 50)); ?><?php echo strlen($material['description']) > 50 ? '...' : ''; ?></td>
                                    <td><?php echo htmlspecialchars($material['file_name']); ?></td>
                                    <td><?php echo htmlspecialchars(date('Y-m-d', strtotime($material['upload_date']))); ?></td>
                                    <td>
                                        <a href="download_material.php?id=<?php echo $material['id']; ?>" class="btn btn-sm btn-info">Download</a>
                                        <a href="?delete=<?php echo $material['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align: center;">No materials found</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
