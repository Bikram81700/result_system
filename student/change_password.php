<?php
require_once '../includes/functions.php';
require_once '../includes/db.php';
requireStudent();
$title = "Change Password"; $page = "password";
$uid  = $_SESSION['user_id'];
$msg  = "";

$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id=$uid"));

if (isset($_POST['change'])) {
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
        logActivity($conn, $uid, "Changed password");
        session_destroy();
        header("Location: ../index.php?msg=Password+changed.+Please+login+again.");
        exit();
    }
}
?>
<?php include '../includes/student_header.php'; ?>
<?= $msg ?>
<div class="card" style="max-width:400px;">
  <h3>Change Password</h3>
  <p style="font-size:13px;color:#666;margin-bottom:15px;">After changing, you will be logged out.</p>
  <form method="POST">
    <label>Current Password</label>
    <input type="password" name="current_password" required>
    <label>New Password (min 6 chars)</label>
    <input type="password" name="new_password" required>
    <label>Confirm New Password</label>
    <input type="password" name="confirm_password" required>
    <button type="submit" name="change" class="btn btn-blue">Change Password</button>
  </form>
</div>
<?php include '../includes/footer.php'; ?>
