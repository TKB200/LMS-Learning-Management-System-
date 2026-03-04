<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LMS - Setup Instructions</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.8;
            color: #333;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 2rem;
        }
        
        .setup-container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            padding: 2.5rem;
            border-radius: 8px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        h1 {
            color: #2c3e50;
            margin-bottom: 1rem;
            border-bottom: 3px solid #3498db;
            padding-bottom: 1rem;
        }
        
        h2 {
            color: #3498db;
            margin-top: 2rem;
            margin-bottom: 1rem;
        }
        
        .setup-step {
            background: #ecf0f1;
            padding: 1.5rem;
            margin: 1rem 0;
            border-left: 4px solid #3498db;
            border-radius: 4px;
        }
        
        .setup-step h3 {
            color: #2c3e50;
            margin-bottom: 0.5rem;
        }
        
        .code-block {
            background: #2c3e50;
            color: #ecf0f1;
            padding: 1rem;
            border-radius: 4px;
            margin: 1rem 0;
            overflow-x: auto;
            font-family: 'Courier New', monospace;
            font-size: 0.9rem;
        }
        
        .btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            background-color: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin: 1rem 0.5rem 1rem 0;
            transition: background-color 0.3s;
            border: none;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 500;
        }
        
        .btn:hover {
            background-color: #2980b9;
        }
        
        .btn-success {
            background-color: #27ae60;
        }
        
        .btn-success:hover {
            background-color: #229954;
        }
        
        .credentials {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            border-radius: 4px;
            padding: 1.5rem;
            margin: 1rem 0;
            color: #155724;
        }
        
        .credentials h3 {
            color: #155724;
            margin-bottom: 0.5rem;
        }
        
        .credentials p {
            margin: 0.3rem 0;
            font-weight: 500;
        }
        
        .warning {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 4px;
            padding: 1.5rem;
            margin: 1rem 0;
            color: #856404;
        }
        
        .success {
            color: #27ae60;
            font-weight: 600;
        }
        
        ul {
            margin-left: 2rem;
            margin-bottom: 1rem;
        }
        
        li {
            margin: 0.5rem 0;
        }
        
        .button-group {
            text-align: center;
            margin: 2rem 0;
            padding: 2rem 0;
            border-top: 1px solid #ddd;
            border-bottom: 1px solid #ddd;
        }
    </style>
</head>
<body>
    <div class="setup-container">
        <h1>🎓 Learning Management System (LMS) - Setup Guide</h1>
        
        <div class="warning">
            <strong>⚠️ Important:</strong> Before using the LMS, you must complete the setup by running the database initialization script.
        </div>
        
        <h2>Step 1: Initialize Database</h2>
        <div class="setup-step">
            <h3>Run the Database Setup Script</h3>
            <p>Click the button below to create the database and all necessary tables:</p>
            <a href="config/setup_db.php" class="btn btn-success">Create Database Now</a>
            <p style="font-size: 0.9rem; color: #7f8c8d; margin-top: 1rem;">
                This will create the 'lms_db' database and all required tables, and also create a default admin account.
            </p>
        </div>
        
        <h2>Step 2: Default Credentials</h2>
        <div class="credentials">
            <h3>Admin Account (Created after database setup)</h3>
            <p><strong>Username:</strong> admin</p>
            <p><strong>Password:</strong> admin123</p>
            <p style="font-size: 0.85rem; margin-top: 1rem; color: #566573;">
                ⚠️ Please change this password after your first login!
            </p>
        </div>
        
        <h2>Step 3: Access the System</h2>
        <div class="setup-step">
            <h3>Login to LMS</h3>
            <p>Once the database is initialized, use the credentials above to login:</p>
            <a href="login.php" class="btn">Go to Login</a>
        </div>
        
        <h2>Key Features</h2>
        <div class="setup-step">
            <h3>Administrator Features:</h3>
            <ul>
                <li>✅ Create, Read, Update, Delete (CRUD) student accounts</li>
                <li>✅ Reset student passwords</li>
                <li>✅ Create assignments with deadlines</li>
                <li>✅ Upload learning materials</li>
                <li>✅ View and grade student submissions</li>
                <li>✅ Manage system dashboard</li>
            </ul>
            
            <h3>Student Features:</h3>
            <ul>
                <li>✅ Register for an account</li>
                <li>✅ View all assignments</li>
                <li>✅ Submit assignments with file uploads</li>
                <li>✅ Download learning materials</li>
                <li>✅ View personal progress and grades</li>
                <li>✅ Track submission status</li>
            </ul>
        </div>
        
        <h2>System Requirements</h2>
        <div class="setup-step">
            <ul>
                <li>XAMPP (or any server with Apache and MySQL)</li>
                <li>PHP 7.0 or higher</li>
                <li>MySQL 5.7 or higher</li>
                <li>Modern web browser</li>
            </ul>
        </div>
        
        <h2>File Structure</h2>
        <div class="code-block">
/LMS/
├── config/              (Database configuration)
├── includes/            (Functions and session management)
├── admin/               (Admin dashboard and management)
├── student/             (Student dashboard and features)
├── uploads/             (Assignment and material storage)
├── css/                 (Styling)
├── login.php            (Login page)
├── register.php         (Student registration)
└── index.php            (Main entry point)
        </div>
        
        <div class="button-group">
            <h3>Ready to Get Started?</h3>
            <a href="config/setup_db.php" class="btn btn-success btn-large" style="padding: 1rem 2rem; font-size: 1.1rem;">
                Step 1: Create Database
            </a>
            <a href="login.php" class="btn" style="padding: 1rem 2rem; font-size: 1.1rem;">
                Step 3: Go to Login
            </a>
        </div>
        
        <div class="warning" style="margin-top: 2rem;">
            <strong>Setup Checklist:</strong>
            <ul style="margin-left: 1.5rem; margin-top: 0.5rem;">
                <li>☐ XAMPP is running (Apache and MySQL active)</li>
                <li>☐ Run database setup script (create_db.php)</li>
                <li>☐ Admin account created (username: admin, password: admin123)</li>
                <li>☐ Ready to login!</li>
            </ul>
        </div>
    </div>
</body>
</html>
