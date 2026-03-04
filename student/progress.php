<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

requireStudent();

$progress = getStudentProgress($_SESSION['user_id']);
$submissions = getStudentAssignmentSubmissions($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Progress</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <nav class="navbar">
            <div class="navbar-brand">LMS - Student Dashboard</div>
            <ul class="navbar-menu">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="assignments.php">Assignments</a></li>
                <li><a href="materials.php">Learning Materials</a></li>
                <li><a href="progress.php" class="active">My Progress</a></li>
                <li><a href="../logout.php">Logout (<?php echo htmlspecialchars($_SESSION['full_name']); ?>)</a></li>
            </ul>
        </nav>
        
        <main class="main-content">
            <h1>My Progress</h1>
            
            <div class="section">
                <h2>Overall Progress Statistics</h2>
                
                <?php if ($progress): ?>
                    <div class="progress-grid">
                        <div class="progress-card">
                            <h3>Total Assignments</h3>
                            <p class="progress-number"><?php echo $progress['total_assignments']; ?></p>
                        </div>
                        
                        <div class="progress-card">
                            <h3>Submitted</h3>
                            <p class="progress-number"><?php echo $progress['submitted_assignments']; ?></p>
                            <p style="font-size: 12px;">
                                <?php 
                                $percentage = $progress['total_assignments'] > 0 
                                    ? round(($progress['submitted_assignments'] / $progress['total_assignments']) * 100, 1) 
                                    : 0;
                                echo $percentage . '%';
                                ?>
                            </p>
                        </div>
                        
                        <div class="progress-card">
                            <h3>Graded</h3>
                            <p class="progress-number"><?php echo $progress['graded_assignments']; ?></p>
                            <p style="font-size: 12px;">
                                <?php 
                                $percentage = $progress['total_assignments'] > 0 
                                    ? round(($progress['graded_assignments'] / $progress['total_assignments']) * 100, 1) 
                                    : 0;
                                echo $percentage . '%';
                                ?>
                            </p>
                        </div>
                        
                        <div class="progress-card">
                            <h3>Average Grade</h3>
                            <p class="progress-number"><?php echo number_format($progress['average_grade'] ?? 0, 2); ?>%</p>
                            <p style="font-size: 12px;">Based on graded assignments</p>
                        </div>
                    </div>
                <?php else: ?>
                    <p>No progress data available yet.</p>
                <?php endif; ?>
            </div>
            
            <div class="section">
                <h2>Detailed Assignment Progress</h2>
                
                <?php if (!empty($submissions)): ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Assignment Title</th>
                                <th>Deadline</th>
                                <th>Status</th>
                                <th>Submission Date</th>
                                <th>Grade</th>
                                <th>Comments</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($submissions as $submission): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($submission['title']); ?></td>
                                    <td><?php echo htmlspecialchars(date('Y-m-d H:i', strtotime($submission['deadline']))); ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo $submission['status'] === 'graded' ? 'success' : ($submission['status'] === 'submitted' ? 'info' : 'warning'); ?>">
                                            <?php echo htmlspecialchars(ucfirst($submission['status'])); ?>
                                        </span>
                                    </td>
                                    <td><?php echo $submission['status'] !== 'pending' ? htmlspecialchars(date('Y-m-d H:i', strtotime($submission['submission_date']))) : '-'; ?></td>
                                    <td><?php echo $submission['grade'] ? htmlspecialchars($submission['grade']) . '%' : '-'; ?></td>
                                    <td><?php echo $submission['comments'] ? htmlspecialchars(substr($submission['comments'], 0, 50)) . (strlen($submission['comments']) > 50 ? '...' : '') : '-'; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>No submissions yet.</p>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>
