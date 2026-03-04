<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

requireStudent();

$materials = getAllMaterials();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learning Materials</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <nav class="navbar">
            <div class="navbar-brand">LMS - Student Dashboard</div>
            <ul class="navbar-menu">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="assignments.php">Assignments</a></li>
                <li><a href="materials.php" class="active">Learning Materials</a></li>
                <li><a href="progress.php">My Progress</a></li>
                <li><a href="../logout.php">Logout (<?php echo htmlspecialchars($_SESSION['full_name']); ?>)</a></li>
            </ul>
        </nav>
        
        <main class="main-content">
            <h1>Learning Materials</h1>
            
            <div class="section">
                <?php if (!empty($materials)): ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Description</th>
                                <th>File Name</th>
                                <th>Upload Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($materials as $material): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($material['title']); ?></strong></td>
                                    <td><?php echo htmlspecialchars(substr($material['description'], 0, 75)); ?><?php echo strlen($material['description']) > 75 ? '...' : ''; ?></td>
                                    <td><?php echo htmlspecialchars($material['file_name']); ?></td>
                                    <td><?php echo htmlspecialchars(date('Y-m-d', strtotime($material['upload_date']))); ?></td>
                                    <td>
                                        <a href="download_material.php?id=<?php echo $material['id']; ?>" class="btn btn-sm btn-primary">Download</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>No learning materials available yet.</p>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>
