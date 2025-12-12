<?php
session_start();
include 'db_connection.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Automatically set role to student
    $role = 'student';

    // Check if email already exists
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        header("Location: register.php?error=Email already taken");
        exit();
    }

    // Insert user
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $hashed_password, $role);

    if ($stmt->execute()) {
        // Create session
        $_SESSION['user_id'] = $stmt->insert_id;
        $_SESSION['username'] = $name;
        $_SESSION['role'] = $role;

        // Redirect
        header("Location: student-dashboard.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>LMS Register</title>
    <link rel="stylesheet" href="auth.css">
</head>
<body>

<div class="auth-container">
    <form class="auth-card" id="register-form" action="register.php" method="POST">
        <h2>Create Account</h2>
        <p class="subtitle">Join as a Student</p>

        <!-- Show error if exists -->
        <?php if (isset($_GET['error'])): ?>
            <p style="color:red; text-align:center;">
                <?= htmlspecialchars($_GET['error']) ?>
            </p>
        <?php endif; ?>

        <div class="input-group">
            <label>Full Name</label>
            <input type="text" name="name" required placeholder="Enter full name">
        </div>

        <div class="input-group">
            <label>Email</label>
            <input type="email" name="email" required placeholder="Enter email">
        </div>

        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password" required placeholder="Enter password">
        </div>

        <!-- Role is now forced in PHP, removed from form -->

        <button class="btn" type="submit">Register as Student</button>

        <p class="switch">
            Already have an account?
            <a href="login.php">Login</a>
        </p>
    </form>
</div>

</body>
</html>
