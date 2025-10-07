<?php
session_start();

// Session timeout (in seconds)
$timeout_duration = 300; // 5 minutes

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

// Check for session timeout
if (isset($_SESSION['login_time']) && (time() - $_SESSION['login_time']) > $timeout_duration) {
    session_unset();
    session_destroy();
    header("Location: index.php?timeout=1");
    exit();
}

// Update last activity time
$_SESSION['login_time'] = time();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>
<style>
body {
    font-family: "Segoe UI", Arial;
    background-color: #f4f6f9;
    margin: 0;
    padding: 0;
}
.header {
    background-color: #007bff;
    color: white;
    padding: 15px;
    text-align: center;
}
.container {
    max-width: 800px;
    margin: 40px auto;
    background: #fff;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}
button {
    padding: 10px 20px;
    background-color: #dc3545;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}
button:hover { background-color: #b02a37; }
</style>
</head>
<body>

<div class="header">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> 👋</h2>
</div>

<div class="container">
    <p>You are logged in to the protected dashboard.</p>
    <p>Session started at: <b><?php echo date("H:i:s", $_SESSION['login_time']); ?></b></p>

    <form action="logout.php" method="POST">
        <button type="submit">Logout</button>
    </form>
</div>

</body>
</html>
