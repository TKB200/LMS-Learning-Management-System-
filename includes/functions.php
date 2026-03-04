<?php
// Database Functions

require_once __DIR__ . '/../config/db.php';

// User Functions
function createUser($username, $email, $password, $full_name, $role = 'student') {
    global $conn;
    
    $username = $conn->real_escape_string($username);
    $email = $conn->real_escape_string($email);
    $full_name = $conn->real_escape_string($full_name);
    
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    $sql = "INSERT INTO users (username, email, password, role, full_name) 
            VALUES ('$username', '$email', '$hashed_password', '$role', '$full_name')";
    
    return $conn->query($sql);
}

function getUserById($id) {
    global $conn;
    
    $id = (int)$id;
    $sql = "SELECT id, username, email, role, full_name, registration_date, is_active FROM users WHERE id = $id";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    return null;
}

function getAllStudents() {
    global $conn;
    
    $sql = "SELECT id, username, email, full_name, registration_date, is_active FROM users WHERE role = 'student' ORDER BY full_name";
    $result = $conn->query($sql);
    
    $students = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $students[] = $row;
        }
    }
    return $students;
}

function deleteUser($id) {
    global $conn;
    
    $id = (int)$id;
    $sql = "DELETE FROM users WHERE id = $id AND role = 'student'";
    
    return $conn->query($sql);
}

function updateUserPassword($id, $new_password) {
    global $conn;
    
    $id = (int)$id;
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    
    $sql = "UPDATE users SET password = '$hashed_password' WHERE id = $id";
    
    return $conn->query($sql);
}

function authenticateUser($username, $password) {
    global $conn;
    
    $username = $conn->real_escape_string($username);
    
    $sql = "SELECT id, username, email, role, full_name, is_active, password FROM users WHERE username = '$username'";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        if ($user['is_active'] && password_verify($password, $user['password'])) {
            return array(
                'id' => $user['id'],
                'username' => $user['username'],
                'email' => $user['email'],
                'role' => $user['role'],
                'full_name' => $user['full_name']
            );
        }
    }
    return false;
}

// Assignment Functions
function createAssignment($title, $description, $deadline, $created_by) {
    global $conn;
    
    $title = $conn->real_escape_string($title);
    $description = $conn->real_escape_string($description);
    $deadline = $conn->real_escape_string($deadline);
    $created_by = (int)$created_by;
    
    $sql = "INSERT INTO assignments (title, description, deadline, created_by) 
            VALUES ('$title', '$description', '$deadline', $created_by)";
    
    return $conn->query($sql);
}

function getAssignmentById($id) {
    global $conn;
    
    $id = (int)$id;
    $sql = "SELECT * FROM assignments WHERE id = $id";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    return null;
}

function getAllAssignments() {
    global $conn;
    
    $sql = "SELECT * FROM assignments ORDER BY deadline DESC";
    $result = $conn->query($sql);
    
    $assignments = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $assignments[] = $row;
        }
    }
    return $assignments;
}

function deleteAssignment($id) {
    global $conn;
    
    $id = (int)$id;
    $sql = "DELETE FROM assignments WHERE id = $id";
    
    return $conn->query($sql);
}

function updateAssignment($id, $title, $description, $deadline) {
    global $conn;
    
    $id = (int)$id;
    $title = $conn->real_escape_string($title);
    $description = $conn->real_escape_string($description);
    $deadline = $conn->real_escape_string($deadline);
    
    $sql = "UPDATE assignments SET title = '$title', description = '$description', deadline = '$deadline' WHERE id = $id";
    
    return $conn->query($sql);
}

// Learning Materials Functions
function uploadMaterial($title, $description, $file_path, $file_name, $uploaded_by) {
    global $conn;
    
    $title = $conn->real_escape_string($title);
    $description = $conn->real_escape_string($description);
    $file_path = $conn->real_escape_string($file_path);
    $file_name = $conn->real_escape_string($file_name);
    $uploaded_by = (int)$uploaded_by;
    
    $sql = "INSERT INTO learning_materials (title, description, file_path, file_name, uploaded_by) 
            VALUES ('$title', '$description', '$file_path', '$file_name', $uploaded_by)";
    
    return $conn->query($sql);
}

function getAllMaterials() {
    global $conn;
    
    $sql = "SELECT id, title, description, file_name, uploaded_by, upload_date FROM learning_materials ORDER BY upload_date DESC";
    $result = $conn->query($sql);
    
    $materials = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $materials[] = $row;
        }
    }
    return $materials;
}

function deleteMaterial($id) {
    global $conn;
    
    $id = (int)$id;
    
    // Get file path before deletion
    $sql = "SELECT file_path FROM learning_materials WHERE id = $id";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $file_path = $row['file_path'];
        
        // Delete from database
        $sql = "DELETE FROM learning_materials WHERE id = $id";
        if ($conn->query($sql)) {
            // Delete physical file
            if (file_exists($file_path)) {
                unlink($file_path);
            }
            return true;
        }
    }
    return false;
}

// Student Assignment Functions
function submitAssignment($assignment_id, $student_id, $file_path, $file_name) {
    global $conn;
    
    $assignment_id = (int)$assignment_id;
    $student_id = (int)$student_id;
    $file_path = $conn->real_escape_string($file_path);
    $file_name = $conn->real_escape_string($file_name);
    
    $sql = "INSERT INTO student_assignments (assignment_id, student_id, file_path, file_name, status) 
            VALUES ($assignment_id, $student_id, '$file_path', '$file_name', 'submitted')
            ON DUPLICATE KEY UPDATE file_path = '$file_path', file_name = '$file_name', status = 'submitted', submission_date = CURRENT_TIMESTAMP";
    
    return $conn->query($sql);
}

function getStudentAssignmentSubmissions($student_id) {
    global $conn;
    
    $student_id = (int)$student_id;
    $sql = "SELECT sa.id, sa.assignment_id, a.title, a.deadline, sa.file_name, sa.submission_date, sa.status, sa.grade, sa.comments
            FROM student_assignments sa
            JOIN assignments a ON sa.assignment_id = a.id
            WHERE sa.student_id = $student_id
            ORDER BY a.deadline DESC";
    
    $result = $conn->query($sql);
    
    $submissions = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $submissions[] = $row;
        }
    }
    return $submissions;
}

function getAssignmentSubmissions($assignment_id) {
    global $conn;
    
    $assignment_id = (int)$assignment_id;
    $sql = "SELECT sa.id, sa.student_id, u.full_name, u.username, sa.file_name, sa.submission_date, sa.status, sa.grade
            FROM student_assignments sa
            JOIN users u ON sa.student_id = u.id
            WHERE sa.assignment_id = $assignment_id
            ORDER BY u.full_name";
    
    $result = $conn->query($sql);
    
    $submissions = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $submissions[] = $row;
        }
    }
    return $submissions;
}

function gradeSubmission($submission_id, $grade, $comments) {
    global $conn;
    
    $submission_id = (int)$submission_id;
    $grade = (float)$grade;
    $comments = $conn->real_escape_string($comments);
    
    $sql = "UPDATE student_assignments SET status = 'graded', grade = $grade, comments = '$comments' WHERE id = $submission_id";
    
    if ($conn->query($sql)) {
        updateStudentProgress($submission_id);
        return true;
    }
    return false;
}

// Student Progress Functions
function updateStudentProgress($submission_id = null) {
    global $conn;
    
    if ($submission_id) {
        // Get student_id from submission
        $submission_id = (int)$submission_id;
        $sql = "SELECT student_id FROM student_assignments WHERE id = $submission_id";
        $result = $conn->query($sql);
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $student_id = $row['student_id'];
        } else {
            return false;
        }
    } else {
        return false;
    }
    
    // Calculate progress stats
    $student_id = (int)$student_id;
    
    $sql = "SELECT 
                COUNT(*) as total_assignments,
                SUM(CASE WHEN status != 'pending' THEN 1 ELSE 0 END) as submitted_assignments,
                SUM(CASE WHEN status = 'graded' THEN 1 ELSE 0 END) as graded_assignments,
                AVG(CASE WHEN status = 'graded' THEN grade ELSE NULL END) as average_grade
            FROM student_assignments
            WHERE student_id = $student_id";
    
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        $total = (int)$row['total_assignments'];
        $submitted = (int)$row['submitted_assignments'] ?: 0;
        $graded = (int)$row['graded_assignments'] ?: 0;
        $average = $row['average_grade'] ?: 0;
        
        $sql = "INSERT INTO student_progress (student_id, total_assignments, submitted_assignments, graded_assignments, average_grade)
                VALUES ($student_id, $total, $submitted, $graded, $average)
                ON DUPLICATE KEY UPDATE
                total_assignments = $total,
                submitted_assignments = $submitted,
                graded_assignments = $graded,
                average_grade = $average,
                last_updated = CURRENT_TIMESTAMP";
        
        return $conn->query($sql);
    }
    return false;
}

function getStudentProgress($student_id) {
    global $conn;
    
    $student_id = (int)$student_id;
    $sql = "SELECT * FROM student_progress WHERE student_id = $student_id";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    return null;
}

function initializeStudentProgress($student_id) {
    global $conn;
    
    $student_id = (int)$student_id;
    $sql = "INSERT IGNORE INTO student_progress (student_id) VALUES ($student_id)";
    
    return $conn->query($sql);
}
?>
