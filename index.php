<?php
session_start();
include 'db.php';

$message = "";

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "<div class='message error'>Please enter a valid email address.</div>";
    } else {
        $stmt = $conn->prepare("SELECT id, name, email, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                header("Location: dashboard.php");
                exit();
            } else {
                $message = "<div class='message error'>Incorrect password.</div>";
            }
        } else {
            $message = "<div class='message error'>Account not found. Please sign up first.</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Bismillah Drug House - Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="auth-container">
    <div class="logo-box">
        <div class="logo-circle">💊</div>
        <h1>Bismillah Drug House</h1>
        <p>Advanced Pharmacy Management System</p>
    </div>

    <?php echo $message; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Enter your email" required>
        <input type="password" name="password" placeholder="Enter your password" required>
        <button type="submit">Login</button>
    </form>

    <p style="text-align:center; margin-top:10px;">
        Don't have an account? <a href="signup.php">Sign Up</a>
    </p>
</div>
</body>
</html>