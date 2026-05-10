<?php
require_once '../includes/functions.php';
require_once '../includes/db.php';
requireAdmin();
$title = "Settings"; $page = "settings";
$msg = "";

$uid  = $_SESSION['user_id'];
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id=$uid"));

if (isset($_POST['change_password'])) {
    $current = $_POST['current_password'];
    $new     = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];
    if (!password_verify($current, $user['password'])) {
        $msg = "<p class='msg-error'>Current password is wrong.</p>";
    } elseif ($new != $confirm) {
        $msg = "<p class='msg-error'>New passwords do not match.</p>";
    } elseif (strlen($new) < 6) {
        $msg = "<p class='msg-error'>Password must be at least 6 characters.</p>";
    } else {
        $hashed = password_hash($new, PASSWORD_BCRYPT);
        mysqli_query($conn, "UPDATE users SET password='$hashed' WHERE id=$uid");
        logActivity($conn, $uid, "Admin changed password");
        $msg = "<p class='msg-success'>Password changed successfully.</p>";
    }
}
?>
<?php include '../includes/admin_header.php'; ?>
<?= $msg ?>
<div class="card" style="max-width:400px;">
  <h3>Change Password</h3>
  <form method="POST">
    <label>Current Password</label>
    <input type="password" name="current_password" required>
    <label>New Password</label>
    <input type="password" name="new_password" required>
    <label>Confirm New Password</label>
    <input type="password" name="confirm_password" required>
    <button type="submit" name="change_password" class="btn btn-blue">Change Password</button>
  </form>
</div>
<?php include '../includes/footer.php'; ?>
