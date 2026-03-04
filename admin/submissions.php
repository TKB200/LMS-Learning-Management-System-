<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$assignment_id = $_GET['assignment_id'] ?? null;
$submissions = [];
$assignment = null;

if ($assignment_id) {
    $assignment = getAssignmentById($assignment_id);
    if ($assignment) {
        $submissions = getAssignmentSubmissions($assignment_id);
    }
}

$success = '';
$error = '';

// Handle grading
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'grade') {
    $submission_id = (int)$_POST['submission_id'];
    $grade = $_POST['grade'] ?? '';
    $comments = $_POST['comments'] ?? '';
    
    if (!empty($grade) && is_numeric($grade) && $grade >= 0 && $grade <= 100) {
        if (gradeSubmission($submission_id, $grade, $comments)) {
            $success = 'Submission graded successfully!';
            header('Refresh: 1');
        } else {
            $error = 'Failed to grade submission';
        }
    } else {
        $error = 'Please enter a valid grade (0-100)';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Submissions</title>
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
                <li><a href="materials.php">Learning Materials</a></li>
                <li><a href="../logout.php">Logout (<?php echo htmlspecialchars($_SESSION['full_name']); ?>)</a></li>
            </ul>
        </nav>
        
        <main class="main-content">
            <h1>Assignment Submissions</h1>
            
            <?php if (!empty($success)): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <?php if (!empty($error)): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if ($assignment): ?>
                <div class="section">
                    <h2><?php echo htmlspecialchars($assignment['title']); ?></h2>
                    <p><strong>Deadline:</strong> <?php echo htmlspecialchars(date('Y-m-d H:i', strtotime($assignment['deadline']))); ?></p>
                    <p><strong>Description:</strong> <?php echo htmlspecialchars($assignment['description']); ?></p>
                </div>
                
                <div class="section">
                    <h2>Student Submissions</h2>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Student Name</th>
                                <th>Username</th>
                                <th>Submitted File</th>
                                <th>Submission Date</th>
                                <th>Status</th>
                                <th>Grade</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($submissions)): ?>
                                <?php foreach ($submissions as $submission): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($submission['full_name']); ?></td>
                                        <td><?php echo htmlspecialchars($submission['username']); ?></td>
                                        <td>
                                            <?php if ($submission['file_name']): ?>
                                                <a href="download_submission.php?file=<?php echo urlencode($submission['file_name']); ?>&student=<?php echo $submission['student_id']; ?>&assign=<?php echo $assignment_id; ?>" class="btn btn-sm btn-info">Download</a>
                                            <?php else: ?>
                                                Not submitted
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo $submission['file_name'] ? htmlspecialchars(date('Y-m-d H:i', strtotime($submission['submission_date']))) : '-'; ?></td>
                                        <td>
                                            <span class="badge badge-<?php echo $submission['status'] === 'graded' ? 'success' : ($submission['status'] === 'submitted' ? 'info' : 'warning'); ?>">
                                                <?php echo htmlspecialchars(ucfirst($submission['status'])); ?>
                                            </span>
                                        </td>
                                        <td><?php echo $submission['grade'] ? htmlspecialchars($submission['grade']) : '-'; ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-primary" onclick="showGradeModal(<?php echo $submission['id']; ?>, '<?php echo htmlspecialchars($submission['full_name']); ?>', '<?php echo htmlspecialchars($submission['grade'] ?? ''); ?>')">Grade</button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" style="text-align: center;">No submissions found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p>Please select an assignment to view submissions. <a href="assignments.php">Back to Assignments</a></p>
            <?php endif; ?>
        </main>
    </div>
    
    <!-- Grade Modal -->
    <div id="gradeModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeGradeModal()">&times;</span>
            <h2>Grade Submission</h2>
            <form method="POST" action="">
                <input type="hidden" name="action" value="grade">
                <input type="hidden" id="grade_submission_id" name="submission_id" value="">
                
                <p id="grade_student_name"></p>
                
                <div class="form-group">
                    <label for="grade">Grade (0-100):</label>
                    <input type="number" id="grade" name="grade" min="0" max="100" required>
                </div>
                
                <div class="form-group">
                    <label for="comments">Comments:</label>
                    <textarea id="comments" name="comments" rows="4"></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary">Submit Grade</button>
                <button type="button" class="btn btn-secondary" onclick="closeGradeModal()">Cancel</button>
            </form>
        </div>
    </div>
    
    <script>
        function showGradeModal(submissionId, studentName, currentGrade) {
            document.getElementById('grade_submission_id').value = submissionId;
            document.getElementById('grade_student_name').textContent = 'Grading submission from: ' + studentName;
            document.getElementById('grade').value = currentGrade || '';
            document.getElementById('gradeModal').style.display = 'block';
        }
        
        function closeGradeModal() {
            document.getElementById('gradeModal').style.display = 'none';
        }
        
        window.onclick = function(event) {
            const modal = document.getElementById('gradeModal');
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>
