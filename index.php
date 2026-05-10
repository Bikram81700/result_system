<?php
require_once 'includes/functions.php';
require_once 'includes/db.php';

if (isLoggedIn()) {
    header("Location: " . (isAdmin() ? "admin/dashboard.php" : "student/dashboard.php"));
    exit();
}

$error = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' LIMIT 1");
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role']     = $user['role'];
        $_SESSION['name']     = $user['full_name'];
        logActivity($conn, $user['id'], "Logged in");
        header("Location: " . ($user['role'] == 'admin' ? "admin/dashboard.php" : "student/dashboard.php"));
        exit();
    } else {
        $error = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login - Result System</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="login-wrap">
  <div class="login-box">
    <h2>Result Publication System</h2>
    <?php if ($error): ?>
      <p class="msg-error"><?= $error ?></p>
    <?php endif; ?>
    <form method="POST">
      <label>Username</label>
      <input type="text" name="username" placeholder="Enter username" required autofocus>
      <label>Password</label>
      <input type="password" name="password" placeholder="Enter password" required>
      <button type="submit" class="btn btn-blue" style="width:100%;padding:10px;">Login</button>
    </form>
    <p style="text-align:center;font-size:12px;margin-top:15px;color:#666;">
      Admin: admin / password &nbsp;|&nbsp; Student: bikram001 / password
    </p>
  </div>
</div>
</body>
</html>
