<?php // activity_log.php
require_once '../includes/functions.php';
require_once '../includes/db.php';
requireAdmin();
$title = "Activity Log"; $page = "log";
$logs = mysqli_query($conn, "
    SELECT al.*, u.full_name FROM activity_log al
    LEFT JOIN users u ON al.user_id=u.id
    ORDER BY al.created_at DESC LIMIT 50
");
?>
<?php include '../includes/admin_header.php'; ?>
<div class="card">
  <h3>Activity Log (Last 50)</h3>
  <table>
    <tr><th>#</th><th>User</th><th>Action</th><th>IP</th><th>Date/Time</th></tr>
    <?php $i=1; while ($row = mysqli_fetch_assoc($logs)): ?>
    <tr>
      <td><?= $i++ ?></td>
      <td><?= htmlspecialchars($row['full_name'] ?? 'System') ?></td>
      <td><?= htmlspecialchars($row['action']) ?></td>
      <td><?= $row['ip_address'] ?></td>
      <td><?= $row['created_at'] ?></td>
    </tr>
    <?php endwhile; ?>
  </table>
</div>
<?php include '../includes/footer.php'; ?>
