/**
 * Learning Management System (LMS) - README
 * 
 * This is a complete Learning Management System built with PHP and MySQL.
 * 
 * ============================================
 * FEATURES
 * ============================================
 * 
 * ADMINISTRATOR:
 * - Create, Read, Update, Delete (CRUD) student accounts
 * - Reset student passwords
 * - Create and manage assignments with deadlines
 * - Upload learning materials
 * - View student submissions
 * - Grade assignments and provide feedback
 * - View system statistics
 * 
 * STUDENTS:
 * - Register for the LMS
 * - View all assignments
 * - Submit assignments (with file uploads)
 * - Download learning materials
 * - View personal progress and grades
 * - Track assignment submissions and status
 * 
 * ============================================
 * INSTALLATION STEPS
 * ============================================
 * 
 * 1. COPY PROJECT FILES
 *    Copy the entire LMS folder to: C:\xampp\htdocs\
 * 
 * 2. CREATE DATABASE
 *    - Open your browser and go to: http://localhost/phpmyadmin
 *    - OR go to: http://localhost/LMS/config/setup_db.php
 *    - This will automatically create the database and tables
 * 
 * 3. DATABASE CONFIGURATION
 *    Edit the file: config/db.php
 *    Update these values if your MySQL settings are different:
 *    - DB_HOST: localhost
 *    - DB_USER: root
 *    - DB_PASS: (empty by default in XAMPP)
 *    - DB_NAME: lms_db
 * 
 * 4. START XAMPP
 *    - Start Apache and MySQL services in XAMPP Control Panel
 * 
 * 5. ACCESS THE SYSTEM
 *    Open your browser and go to: http://localhost/LMS
 * 
 * ============================================
 * DEFAULT LOGIN CREDENTIALS
 * ============================================
 * 
 * Admin Account:
 * - Username: admin
 * - Password: admin123
 * 
 * Note: Change this password after first login!
 * 
 * ============================================
 * FILE STRUCTURE
 * ============================================
 * 
 * /LMS/
 * ├── config/
 * │   ├── db.php              - Database configuration
 * │   └── setup_db.php        - Database initialization script
 * ├── includes/
 * │   ├── functions.php       - All database functions
 * │   └── session.php         - Session and authentication
 * ├── admin/
 * │   ├── dashboard.php       - Admin dashboard
 * │   ├── users.php           - User management
 * │   ├── assignments.php     - Assignment management
 * │   ├── submissions.php     - View and grade submissions
 * │   ├── materials.php       - Learning materials management
 * │   ├── download_material.php
 * │   └── download_submission.php
 * ├── student/
 * │   ├── dashboard.php       - Student dashboard
 * │   ├── assignments.php     - View and submit assignments
 * │   ├── materials.php       - View and download materials
 * │   ├── progress.php        - View personal progress
 * │   ├── download_material.php
 * │   └── download_assignment.php
 * ├── uploads/
 * │   ├── assignments/        - Student submission files
 * │   └── materials/          - Learning material files
 * ├── css/
 * │   └── style.css           - Main stylesheet
 * ├── login.php               - Login page
 * ├── register.php            - Student registration
 * ├── logout.php              - Logout function
 * ├── unauthorized.php        - Unauthorized access page
 * └── README.txt              - This file
 * 
 * ============================================
 * DATABASE STRUCTURE
 * ============================================
 * 
 * USERS TABLE:
 * - id: Primary key
 * - username: Unique username
 * - email: Unique email address
 * - password: Hashed password
 * - role: 'admin' or 'student'
 * - full_name: User's full name
 * - registration_date: Account creation date
 * - is_active: Account status
 * 
 * ASSIGNMENTS TABLE:
 * - id: Primary key
 * - title: Assignment title
 * - description: Assignment details
 * - deadline: Due date and time
 * - created_by: Admin user ID
 * - created_date: Creation date
 * - updated_date: Last modification date
 * 
 * STUDENT_ASSIGNMENTS TABLE (Submissions):
 * - id: Primary key
 * - assignment_id: Reference to assignment
 * - student_id: Reference to student
 * - file_path: Path to uploaded file
 * - file_name: Original filename
 * - submission_date: When submitted
 * - status: 'pending', 'submitted', or 'graded'
 * - grade: Numeric grade (0-100)
 * - comments: Teacher feedback
 * 
 * LEARNING_MATERIALS TABLE:
 * - id: Primary key
 * - title: Material title
 * - description: Material details
 * - file_path: Path to material file
 * - file_name: Original filename
 * - uploaded_by: Admin user ID
 * - upload_date: Upload date
 * 
 * STUDENT_PROGRESS TABLE:
 * - id: Primary key
 * - student_id: Reference to student
 * - total_assignments: Total assignments
 * - submitted_assignments: Number submitted
 * - graded_assignments: Number graded
 * - average_grade: Average grade percentage
 * - last_updated: Last update date
 * 
 * ============================================
 * USER WORKFLOWS
 * ============================================
 * 
 * ADMINISTRATOR WORKFLOW:
 * 1. Login with admin credentials
 * 2. Go to Users section to create/manage students
 * 3. Go to Assignments to create new assignments with deadlines
 * 4. Go to Materials to upload learning materials
 * 5. View submissions and grade them with feedback
 * 6. Check dashboard for system overview
 * 
 * STUDENT WORKFLOW:
 * 1. Register for an account (or use admin-created account)
 * 2. Login to the system
 * 3. View dashboard with overview
 * 4. Go to Assignments to view all tasks
 * 5. Submit assignments by uploading files
 * 6. Download learning materials from Materials section
 * 7. Check Progress page to see grades and feedback
 * 
 * ============================================
 * SECURITY NOTES
 * ============================================
 * 
 * - Passwords are hashed using PHP password_hash()
 * - Session-based authentication is used
 * - User roles restrict access to different sections
 * - File uploads are stored outside web root when possible
 * - SQL injection is prevented using prepared statements
 * - File size limits are enforced (50MB for assignments, 100MB for materials)
 * 
 * ============================================
 * TROUBLESHOOTING
 * ============================================
 * 
 * Problem: "Connection failed: Connection refused"
 * Solution: Make sure MySQL is running in XAMPP Control Panel
 * 
 * Problem: "Database not found"
 * Solution: Run setup_db.php from the browser to create the database
 * 
 * Problem: Cannot upload files
 * Solution: Make sure uploads/ folders have write permissions (chmod 755)
 * 
 * Problem: Cannot login
 * Solution: Check that the database is created and populated with users
 * 
 * ============================================
 * SUPPORT & DOCUMENTATION
 * ============================================
 * 
 * For questions or issues, check the following:
 * 1. Is XAMPP running (Apache and MySQL)?
 * 2. Is the database created? (Check with setup_db.php)
 * 3. Are file permissions correct? (uploads folder should be 755)
 * 4. Are credentials correct? (See DEFAULT LOGIN CREDENTIALS above)
 * 
 * ============================================
 */
