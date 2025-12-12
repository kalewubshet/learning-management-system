<?php
session_start();
include 'db_connection.php';

// 🔒 SECURITY CHECK: Kick out anyone who is NOT an admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.html");
    exit();
}

$message = "";

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    // Force the role to be TEACHER
    $role = 'teacher';

    // 1. Check if email exists
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    
    if ($check->get_result()->num_rows > 0) {
        $message = "❌ Error: This email is already registered.";
    } else {
        // 2. Create the Teacher
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $hashed_password, $role);

        if ($stmt->execute()) {
            $message = "✅ Success! Teacher <b>$name</b> has been added.";
        } else {
            $message = "❌ Database Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Teacher</title>
    <link rel="stylesheet" href="auth.css"> <!-- Reusing your login styles -->
</head>
<body>

<div class="auth-container">
    <form class="auth-card" method="POST" action="">
        <h2>Add New Teacher 👨‍🏫</h2>
        <p class="subtitle">Create an account for a teacher</p>

        <!-- Message Display -->
        <?php if ($message != ""): ?>
            <div style="background: #e8f0fe; color: #333; padding: 10px; margin-bottom: 15px; border-radius: 5px; text-align: center;">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="input-group">
            <label>Teacher Name</label>
            <input type="text" name="name" required placeholder="Full Name">
        </div>

        <div class="input-group">
            <label>Teacher Email</label>
            <input type="email" name="email" required placeholder="Email Address">
        </div>

        <div class="input-group">
            <label>Default Password</label>
            <input type="text" name="password" required placeholder="Create a password">
        </div>

        <button class="btn" type="submit" style="background-color: #28a745;">+ Create Teacher</button>

        <p class="switch">
            <a href="admin-dashboard.php">← Back to Dashboard</a>
        </p>
    </form>
</div>

</body>
</html>