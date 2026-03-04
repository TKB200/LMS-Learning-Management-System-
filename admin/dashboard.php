<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$students = getAllStudents();
$total_students = count($students);

$assignments = getAllAssignments();
$total_assignments = count($assignments);

$materials = getAllMaterials();
$total_materials = count($materials);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <nav class="navbar">
            <div class="navbar-brand">LMS - Admin Panel</div>
            <ul class="navbar-menu">
                <li><a href="dashboard.php" class="active">Dashboard</a></li>
                <li><a href="users.php">Users</a></li>
                <li><a href="assignments.php">Assignments</a></li>
                <li><a href="materials.php">Learning Materials</a></li>
                <li><a href="../logout.php">Logout (<?php echo htmlspecialchars($_SESSION['full_name']); ?>)</a></li>
            </ul>
        </nav>
        
        <main class="main-content">
            <h1>Welcome, Administrator!</h1>
            <p>System Overview and Quick Statistics</p>
            
            <div class="dashboard-grid">
                <div class="dashboard-card">
                    <h3>Total Students</h3>
                    <p class="card-number"><?php echo $total_students; ?></p>
                    <a href="users.php" class="btn btn-sm btn-primary">Manage Students</a>
                </div>
                
                <div class="dashboard-card">
                    <h3>Total Assignments</h3>
                    <p class="card-number"><?php echo $total_assignments; ?></p>
                    <a href="assignments.php" class="btn btn-sm btn-primary">View Assignments</a>
                </div>
                
                <div class="dashboard-card">
                    <h3>Learning Materials</h3>
                    <p class="card-number"><?php echo $total_materials; ?></p>
                    <a href="materials.php" class="btn btn-sm btn-primary">Manage Materials</a>
                </div>
            </div>
            
            <div class="section">
                <h2>Quick Actions</h2>
                <div class="quick-actions">
                    <a href="users.php" class="btn btn-primary">Create New Student</a>
                    <a href="assignments.php" class="btn btn-success">Create Assignment</a>
                    <a href="materials.php" class="btn btn-info">Upload Material</a>
                </div>
            </div>
            
            <div class="section">
                <h2>System Information</h2>
                <table class="info-table">
                    <tr>
                        <td><strong>Admin Name:</strong></td>
                        <td><?php echo htmlspecialchars($_SESSION['full_name']); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Username:</strong></td>
                        <td><?php echo htmlspecialchars($_SESSION['username']); ?></td>
                    </tr>
                    <tr>
                        <td><strong>System:</strong></td>
                        <td>Learning Management System (LMS)</td>
                    </tr>
                    <tr>
                        <td><strong>Current Date:</strong></td>
                        <td><?php echo date('Y-m-d H:i:s'); ?></td>
                    </tr>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
