<?php
include 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($name) || empty($email) || empty($password)) {
        $message = "<div class='message error'>All fields are required.</div>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "<div class='message error'>Invalid email format.</div>";
    } elseif (strlen($password) < 6) {
        $message = "<div class='message error'>Password must be at least 6 characters.</div>";
    } else {
        $checkStmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $checkStmt->bind_param("s", $email);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();

        if ($checkResult->num_rows > 0) {
            $message = "<div class='message error'>This email already exists.</div>";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $name, $email, $hashedPassword);

            if ($stmt->execute()) {
                $message = "<div class='message success'>Signup successful! <a href='index.php'>Login now</a></div>";
            } else {
                $message = "<div class='message error'>Something went wrong.</div>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Bismillah Drug House - Sign Up</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="auth-container">
    <div class="logo-box">
        <div class="logo-circle">💊</div>
        <h1>Bismillah Drug House</h1>
        <p>Create your secure account</p>
    </div>

    <?php echo $message; ?>

    <form method="POST">
        <input type="text" name="name" placeholder="Enter your full name" required>
        <input type="email" name="email" placeholder="Enter valid email" required>
        <input type="password" name="password" placeholder="Create password (min 6 chars)" required>
        <button type="submit">Sign Up</button>
    </form>

    <p style="text-align:center; margin-top:10px;">
        Already have an account? <a href="index.php">Login</a>
    </p>
</div>
</body>
</html>