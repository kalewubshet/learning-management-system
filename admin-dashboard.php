<?php
session_start();
require 'db_connection.php';

// 🔒 SECURITY CHECK: Only Admins Allowed
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// 📊 GET STATISTICS
// 1. Count Students
$student_res = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'student'");
$student_count = $student_res->fetch_assoc()['count'];

// 2. Count Teachers
$teacher_res = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'teacher'");
$teacher_count = $teacher_res->fetch_assoc()['count'];

// 3. Get Recent Users
$recent_users = $conn->query("SELECT name, email, role, created_at FROM users ORDER BY created_at DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h2>LMS Admin</h2>
        
        <div class="user-profile">
            <p>👋 <b><?php echo htmlspecialchars($_SESSION['name']); ?></b></p>
            <span class="role-badge">Administrator</span>
        </div>

        <nav class="menu">
            <a href="admin-dashboard.php" class="active">📊 Dashboard</a>
            <a href="add-teacher.php">👨‍🏫 Add Teacher</a>
            <a href="#">👥 Manage Students</a>
            <a href="logout.php" class="logout-btn">🚪 Logout</a>
        </nav>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <header>
            <h1>System Overview</h1>
            <div><?php echo date('F j, Y'); ?></div>
        </header>

        <div class="content-area">
            
            <!-- STATS CARDS -->
            <div class="card-grid">
                <div class="stat-card">
                    <h3>Total Students</h3>
                    <p><?php echo $student_count; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Total Teachers</h3>
                    <p><?php echo $teacher_count; ?></p>
                </div>
                <div class="stat-card">
                    <h3>System Status</h3>
                    <p style="color: green;">● Online</p>
                </div>
            </div>

            <!-- RECENT REGISTRATIONS TABLE -->
            <div class="table-container">
                <h3 style="margin-top: 0;">Recent Users</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $recent_users->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td>
                                <span style="text-transform: capitalize; font-weight: bold; color: #555;">
                                    <?php echo htmlspecialchars($row['role']); ?>
                                </span>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</body>
</html>