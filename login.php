<?php
session_start();
require 'db_connection.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Please enter both email and password.";
    } else {
        // 1. Prepare Query
        $stmt = $conn->prepare("SELECT id, name, password, role FROM users WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // 2. 🔒 VERIFY PASSWORD (SECURE HASH CHECK)
            if (password_verify($password, $user['password'])) {
                
                // 3. Set Session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['role'] = $user['role'];

                // 4. Redirect based on Role
                if ($user['role'] === 'admin') {
                    header("Location: admin-dashboard.php");
                } elseif ($user['role'] === 'teacher') {
                    header("Location: teacher-dashboard.php");
                } elseif ($user['role'] === 'student') {
                    header("Location: student-dashboard.php");
                } else {
                    header("Location: login.php");
                }
                exit();

            } else {
                $error = "Incorrect password.";
            }
        } else {
            $error = "No account found with that email.";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="auth.css">
</head>
<body>

<div class="auth-container">
    <div class="auth-card">
        <h2>Welcome Back 👋</h2>
        <p class="subtitle">Login to your account</p>

        <?php if ($error): ?>
            <div class="alert alert-error">⚠️ <?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="input-group">
                <label>Email</label>
                <input type="email" name="email" required placeholder="admin@gmail.com">
            </div>

            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" required placeholder="admin123">
            </div>

            <button type="submit" class="btn">Login</button>
        </form>

        <div class="switch">
            <a href="register.php">Register as Student</a>
        </div>
    </div>
</div>

</body>
</html>