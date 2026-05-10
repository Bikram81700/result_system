<?php
require_once '../includes/functions.php';
require_once '../includes/db.php';
requireAdmin();
$title = "Dashboard"; $page = "dashboard";

$students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM users WHERE role='student'"))['c'];
$subjects = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM subjects"))['c'];
$results  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM results"))['c'];
$logs     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM activity_log"))['c'];

$recent_logs = mysqli_query($conn, "
    SELECT al.action, al.created_at, u.full_name
    FROM activity_log al
    LEFT JOIN users u ON al.user_id = u.id
    ORDER BY al.created_at DESC LIMIT 10
");
?>
<?php include '../includes/admin_header.php'; ?>

<div class="stats">
  <div class="stat-box"><h4><?= $students ?></h4><p>Students</p></div>
  <div class="stat-box"><h4><?= $subjects ?></h4><p>Subjects</p></div>
  <div class="stat-box"><h4><?= $results ?></h4><p>Results</p></div>
  <div class="stat-box"><h4><?= $logs ?></h4><p>Activity Logs</p></div>
</div>

<div class="card">
  <h3>Recent Activity</h3>
  <table>
    <tr><th>User</th><th>Action</th><th>Date/Time</th></tr>
    <?php while ($row = mysqli_fetch_assoc($recent_logs)): ?>
    <tr>
      <td><?= htmlspecialchars($row['full_name'] ?? 'System') ?></td>
      <td><?= htmlspecialchars($row['action']) ?></td>
      <td><?= $row['created_at'] ?></td>
    </tr>
    <?php endwhile; ?>
  </table>
</div>

<?php include '../includes/footer.php'; ?>
