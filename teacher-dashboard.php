<?php
session_start();

// Block access if not logged in OR not a teacher
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'teacher') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Teacher Dashboard</title>
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body>

<div class="dashboard">
    <h1>Welcome, <?php echo $_SESSION['username']; ?> 👋</h1>
    <p>You are logged in as <b>Teacher</b></p>

    <div class="menu">
        <a href="#">📤 Upload Materials</a>
        <a href="#">🧪 Create Quiz</a>
        <a href="#">👨‍🏫 Manage Students</a>
        <a href="#">📢 Make Announcement</a>
        <a class="logout" href="logout.php">🚪 Logout</a>
    </div>
</div>

</body>
</html>
