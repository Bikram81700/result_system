<?php // preference.php
require_once '../includes/functions.php';
require_once '../includes/db.php';
requireStudent();
$title = "Preferences"; $page = "pref";
$uid  = $_SESSION['user_id'];
$msg  = "";

$pref = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM user_preferences WHERE user_id=$uid"));
$view = $pref['view_type'] ?? 'gpa';

if (isset($_POST['save'])) {
    $new = $_POST['view_type'] == 'percentage' ? 'percentage' : 'gpa';
    mysqli_query($conn, "INSERT INTO user_preferences (user_id, view_type) VALUES ($uid, '$new')
        ON DUPLICATE KEY UPDATE view_type='$new'");
    logActivity($conn, $uid, "Changed preference to: $new");
    $msg = "<p class='msg-success'>Preference saved.</p>";
    $view = $new;
}
?>
<?php include '../includes/student_header.php'; ?>
<?= $msg ?>
<div class="card" style="max-width:400px;">
  <h3>Result View Preference</h3>
  <form method="POST">
    <label><input type="radio" name="view_type" value="gpa" <?= $view=='gpa'?'checked':'' ?>> GPA View (4.0 Scale)</label><br><br>
    <label><input type="radio" name="view_type" value="percentage" <?= $view=='percentage'?'checked':'' ?>> Percentage View</label><br><br>
    <button type="submit" name="save" class="btn btn-blue">Save</button>
    <a href="result.php" class="btn btn-gray">View Result</a>
  </form>
</div>
<?php include '../includes/footer.php'; ?>
