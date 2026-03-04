<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

requireStudent();

$assignments = getAllAssignments();
$submissions = getStudentAssignmentSubmissions($_SESSION['user_id']);
$progress = getStudentProgress($_SESSION['user_id']);

// Create a map of submissions for easier lookup
$submission_map = [];
foreach ($submissions as $sub) {
    $submission_map[$sub['assignment_id']] = $sub;
}

$success = '';
$error = '';

// Handle file upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'submit') {
    $assignment_id = (int)$_POST['assignment_id'];
    
    if (isset($_FILES['assignment_file']) && $_FILES['assignment_file']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['assignment_file'];
        $file_name = basename($file['name']);
        $file_ext = pathinfo($file_name, PATHINFO_EXTENSION);
        
        // Generate unique filename
        $new_file_name = 'assign_' . $assignment_id . '_' . $_SESSION['user_id'] . '_' . time() . '.' . $file_ext;
        $file_path = '../uploads/assignments/' . $new_file_name;
        
        // Validate file size (max 50 MB)
        if ($file['size'] > 52428800) {
            $error = 'File size exceeds maximum limit of 50 MB';
        } else {
            if (move_uploaded_file($file['tmp_name'], $file_path)) {
                if (submitAssignment($assignment_id, $_SESSION['user_id'], $file_path, $file_name)) {
                    $success = 'Assignment submitted successfully!';
                    header('Refresh: 1');
                } else {
                    unlink($file_path);
                    $error = 'Failed to save submission';
                }
            } else {
                $error = 'Failed to upload file';
            }
        }
    } else {
        $error = 'Please select a file to submit';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <nav class="navbar">
            <div class="navbar-brand">LMS - Student Dashboard</div>
            <ul class="navbar-menu">
                <li><a href="dashboard.php" class="active">Dashboard</a></li>
                <li><a href="assignments.php">Assignments</a></li>
                <li><a href="materials.php">Learning Materials</a></li>
                <li><a href="progress.php">My Progress</a></li>
                <li><a href="../logout.php">Logout (<?php echo htmlspecialchars($_SESSION['full_name']); ?>)</a></li>
            </ul>
        </nav>
        
        <main class="main-content">
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</h1>
            
            <?php if (!empty($success)): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <?php if (!empty($error)): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <div class="dashboard-grid">
                <div class="dashboard-card">
                    <h3>Total Assignments</h3>
                    <p class="card-number"><?php echo count($assignments); ?></p>
                    <a href="assignments.php" class="btn btn-sm btn-primary">View All</a>
                </div>
                
                <div class="dashboard-card">
                    <h3>Submitted</h3>
                    <p class="card-number"><?php echo $progress ? $progress['submitted_assignments'] : 0; ?></p>
                    <p style="font-size: 12px;">of <?php echo count($assignments); ?></p>
                </div>
                
                <div class="dashboard-card">
                    <h3>Average Grade</h3>
                    <p class="card-number"><?php echo $progress && $progress['average_grade'] ? number_format($progress['average_grade'], 2) : '0'; ?>%</p>
                    <a href="progress.php" class="btn btn-sm btn-primary">View Details</a>
                </div>
            </div>
            
            <div class="section">
                <h2>Recent Assignments</h2>
                <?php if (!empty($assignments)): ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Assignment Title</th>
                                <th>Deadline</th>
                                <th>Status</th>
                                <th>Grade</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $count = 0;
                            foreach ($assignments as $assignment): 
                                if ($count >= 5) break;
                                $count++;
                                $sub = $submission_map[$assignment['id']] ?? null;
                                $status = $sub ? ucfirst($sub['status']) : 'Pending';
                                $deadline_passed = strtotime($assignment['deadline']) < time();
                            ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($assignment['title']); ?></td>
                                    <td><?php echo htmlspecialchars(date('Y-m-d H:i', strtotime($assignment['deadline']))); ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo $sub ? ($sub['status'] === 'graded' ? 'success' : 'info') : ($deadline_passed ? 'danger' : 'warning'); ?>">
                                            <?php echo $status; ?>
                                        </span>
                                    </td>
                                    <td><?php echo $sub && $sub['grade'] ? htmlspecialchars($sub['grade']) : '-'; ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-primary" onclick="showSubmitModal(<?php echo $assignment['id']; ?>, '<?php echo htmlspecialchars($assignment['title']); ?>')">Submit</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <p style="margin-top: 15px;">
                        <a href="assignments.php" class="btn btn-primary">View All Assignments</a>
                    </p>
                <?php else: ?>
                    <p>No assignments available yet.</p>
                <?php endif; ?>
            </div>
        </main>
    </div>
    
    <!-- Submit Modal -->
    <div id="submitModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeSubmitModal()">&times;</span>
            <h2>Submit Assignment</h2>
            <form method="POST" action="" enctype="multipart/form-data">
                <input type="hidden" name="action" value="submit">
                <input type="hidden" id="submit_assignment_id" name="assignment_id" value="">
                
                <p id="submit_assignment_name"></p>
                
                <div class="form-group">
                    <label for="assignment_file">Select File (Max 50 MB):</label>
                    <input type="file" id="assignment_file" name="assignment_file" required>
                </div>
                
                <button type="submit" class="btn btn-primary">Submit Assignment</button>
                <button type="button" class="btn btn-secondary" onclick="closeSubmitModal()">Cancel</button>
            </form>
        </div>
    </div>
    
    <script>
        function showSubmitModal(assignmentId, assignmentTitle) {
            document.getElementById('submit_assignment_id').value = assignmentId;
            document.getElementById('submit_assignment_name').textContent = 'Submitting: ' + assignmentTitle;
            document.getElementById('submitModal').style.display = 'block';
        }
        
        function closeSubmitModal() {
            document.getElementById('submitModal').style.display = 'none';
        }
        
        window.onclick = function(event) {
            const modal = document.getElementById('submitModal');
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>
