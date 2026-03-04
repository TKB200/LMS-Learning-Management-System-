<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$assignments = getAllAssignments();
$success = '';
$error = '';

// Handle assignment creation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $deadline = $_POST['deadline'] ?? '';
    
    if (!empty($title) && !empty($deadline)) {
        if (createAssignment($title, $description, $deadline, $_SESSION['user_id'])) {
            $success = 'Assignment created successfully!';
            header('Refresh: 1');
        } else {
            $error = 'Failed to create assignment';
        }
    } else {
        $error = 'Title and deadline are required';
    }
}

// Handle assignment deletion
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $assignment_id = (int)$_GET['delete'];
    if (deleteAssignment($assignment_id)) {
        $success = 'Assignment deleted successfully!';
        header('Refresh: 1');
    } else {
        $error = 'Failed to delete assignment';
    }
}

// Handle assignment update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    $assignment_id = (int)$_POST['assignment_id'];
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $deadline = $_POST['deadline'] ?? '';
    
    if (!empty($title) && !empty($deadline)) {
        if (updateAssignment($assignment_id, $title, $description, $deadline)) {
            $success = 'Assignment updated successfully!';
            header('Refresh: 1');
        } else {
            $error = 'Failed to update assignment';
        }
    } else {
        $error = 'Title and deadline are required';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Assignments</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <nav class="navbar">
            <div class="navbar-brand">LMS - Admin Panel</div>
            <ul class="navbar-menu">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="users.php">Users</a></li>
                <li><a href="assignments.php" class="active">Assignments</a></li>
                <li><a href="materials.php">Learning Materials</a></li>
                <li><a href="../logout.php">Logout (<?php echo htmlspecialchars($_SESSION['full_name']); ?>)</a></li>
            </ul>
        </nav>
        
        <main class="main-content">
            <h1>Assignments Management</h1>
            
            <?php if (!empty($success)): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <?php if (!empty($error)): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <div class="section">
                <h2>Create New Assignment</h2>
                <form method="POST" action="" class="form-create">
                    <input type="hidden" name="action" value="create">
                    
                    <div class="form-group">
                        <label for="title">Assignment Title:</label>
                        <input type="text" id="title" name="title" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description:</label>
                        <textarea id="description" name="description" rows="4"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="deadline">Deadline:</label>
                        <input type="datetime-local" id="deadline" name="deadline" required>
                    </div>
                    
                    <button type="submit" class="btn btn-success">Create Assignment</button>
                </form>
            </div>
            
            <div class="section">
                <h2>Assignments List</h2>
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Deadline</th>
                            <th>Created Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($assignments)): ?>
                            <?php foreach ($assignments as $assignment): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($assignment['id']); ?></td>
                                    <td><?php echo htmlspecialchars($assignment['title']); ?></td>
                                    <td><?php echo htmlspecialchars(substr($assignment['description'], 0, 50)); ?><?php echo strlen($assignment['description']) > 50 ? '...' : ''; ?></td>
                                    <td><?php echo htmlspecialchars(date('Y-m-d H:i', strtotime($assignment['deadline']))); ?></td>
                                    <td><?php echo htmlspecialchars(date('Y-m-d', strtotime($assignment['created_date']))); ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-info" onclick="showEditModal(<?php echo $assignment['id']; ?>, '<?php echo htmlspecialchars($assignment['title']); ?>', '<?php echo htmlspecialchars($assignment['description']); ?>', '<?php echo $assignment['deadline']; ?>')">Edit</button>
                                        <a href="submissions.php?assignment_id=<?php echo $assignment['id']; ?>" class="btn btn-sm btn-primary">View Submissions</a>
                                        <a href="?delete=<?php echo $assignment['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align: center;">No assignments found</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
    
    <!-- Edit Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeEditModal()">&times;</span>
            <h2>Edit Assignment</h2>
            <form method="POST" action="">
                <input type="hidden" name="action" value="update">
                <input type="hidden" id="assignment_id" name="assignment_id" value="">
                
                <div class="form-group">
                    <label for="edit_title">Title:</label>
                    <input type="text" id="edit_title" name="title" required>
                </div>
                
                <div class="form-group">
                    <label for="edit_description">Description:</label>
                    <textarea id="edit_description" name="description" rows="4"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="edit_deadline">Deadline:</label>
                    <input type="datetime-local" id="edit_deadline" name="deadline" required>
                </div>
                
                <button type="submit" class="btn btn-primary">Update Assignment</button>
                <button type="button" class="btn btn-secondary" onclick="closeEditModal()">Cancel</button>
            </form>
        </div>
    </div>
    
    <script>
        function showEditModal(assignmentId, title, description, deadline) {
            document.getElementById('assignment_id').value = assignmentId;
            document.getElementById('edit_title').value = title;
            document.getElementById('edit_description').value = description;
            
            // Convert PHP datetime to datetime-local format
            const dt = new Date(deadline);
            const localDatetime = dt.toISOString().slice(0, 16);
            document.getElementById('edit_deadline').value = localDatetime;
            
            document.getElementById('editModal').style.display = 'block';
        }
        
        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }
        
        window.onclick = function(event) {
            const modal = document.getElementById('editModal');
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>
