<?php
session_start();

// 🔒 SECURITY CHECK
// We check for 'name' (not username) because that is what login.php saves.
if (!isset($_SESSION['name']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h2>LMS Portal</h2>
        
        <div class="user-profile">
            <!-- Fixed variable: $_SESSION['name'] -->
            <p>Hello, <b><?php echo htmlspecialchars($_SESSION['name']); ?></b></p>
            <span class="role-badge">Student</span>
        </div>

        <nav class="menu">
            <a href="student-dashboard.php" class="active">🏠 Home</a>
            <a href="#">📚 My Courses</a>
            <a href="#">📝 Quizzes</a>
            <a href="#">📊 My Grades</a>
            <a href="#">📅 Schedule</a>
            <a href="logout.php" class="logout-btn">🚪 Logout</a>
        </nav>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <header>
            <h1>My Learning Dashboard</h1>
            <div><?php echo date('F j, Y'); ?></div>
        </header>

        <div class="content-area">
            
            <p style="margin-bottom: 20px; color: #666;">
                Track your progress and access your study materials.
            </p>

            <!-- STATS CARDS -->
            <div class="card-grid">
                <div class="stat-card">
                    <h3>Enrolled Courses</h3>
                    <p>4</p>
                </div>
                <div class="stat-card">
                    <h3>Pending Tasks</h3>
                    <p style="color: #e67e22;">2</p>
                </div>
                <div class="stat-card">
                    <h3>Attendance</h3>
                    <p style="color: #28a745;">95%</p>
                </div>
            </div>

            <!-- MOCK COURSE LIST -->
            <div class="table-container" style="margin-top: 30px;">
                <h3 style="margin-top: 0;">My Current Courses</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Course Name</th>
                            <th>Instructor</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Introduction to PHP</td>
                            <td>Mr. Smith</td>
                            <td><span style="color: green;">In Progress</span></td>
                            <td><a href="#" style="color: #4a5cff; text-decoration: none;">Continue Learning →</a></td>
                        </tr>
                        <tr>
                            <td>Database Management</td>
                            <td>Ms. Johnson</td>
                            <td><span style="color: green;">In Progress</span></td>
                            <td><a href="#" style="color: #4a5cff; text-decoration: none;">Continue Learning →</a></td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</body>
</html>