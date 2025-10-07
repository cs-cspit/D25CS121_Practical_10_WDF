<?php
session_start();
include 'dbconnection.php';

// Check if user already logged in
if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit();
}

// Handle login form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();

        // Check password (hashed)
        if (hash('sha256', $password) === $row['password']) {
            $_SESSION['username'] = $username;
            $_SESSION['login_time'] = time(); // for timeout
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "❌ Invalid password!";
        }
    } else {
        $error = "⚠️ User not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login</title>
<style>
body {
    font-family: "Segoe UI", Arial;
    background: #f4f6f9;
    display: flex;
    height: 100vh;
    align-items: center;
    justify-content: center;
}
.container {
    background: #fff;
    padding: 40px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    width: 350px;
}
h2 { text-align:center; margin-bottom: 20px; color:#333; }
input {
    width: 100%; padding: 10px; margin: 8px 0;
    border: 1px solid #ccc; border-radius: 6px;
}
button {
    width: 100%; padding: 10px; background: #007bff;
    border: none; color: white; border-radius: 6px;
    font-size: 16px; cursor: pointer;
}
button:hover { background: #0056b3; }
.error { color:red; text-align:center; margin-top:10px; }
</style>
</head>
<body>
<div class="container">
    <h2>Login</h2>
    <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>
    <form method="POST">
        <input type="text" name="username" placeholder="Enter Username" required>
        <input type="password" name="password" placeholder="Enter Password" required>
        <button type="submit">Login</button>
    </form>
</div>
</body>
</html>
